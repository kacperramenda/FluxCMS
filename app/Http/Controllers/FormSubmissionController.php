<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class FormSubmissionController extends Controller
{
    public function store(Request $request, $handle)
    {
        $formDefinition = Form::where('handle', $handle)->firstOrFail();

        // 1. DYNAMICZNA WALIDACJA
        $rules = [];
        foreach ($formDefinition->schema as $field) {
            $rule = $field['required'] ? ['required'] : ['nullable'];
            if ($field['type'] === 'email') $rule[] = 'email';
            $rules[$field['name']] = $rule;
        }

        $validated = $request->validate($rules);

        // 2. ZAPIS DO BAZY
        $formDefinition->submissions()->create([
            'data' => $validated
        ]);

        // 3. WYSYŁKA E-MAIL
        if ($formDefinition->emails_to) {
            if (!empty($formDefinition->smtp_settings['host'])) {
                // Nadpisujemy konfigurację w locie
                Config::set('mail.mailers.smtp.host', $formDefinition->smtp_settings['host']);
                Config::set('mail.mailers.smtp.port', $formDefinition->smtp_settings['port']);
                Config::set('mail.mailers.smtp.username', $formDefinition->smtp_settings['username']);
                Config::set('mail.mailers.smtp.password', $formDefinition->smtp_settings['password']);
                Config::set('mail.mailers.smtp.encryption', $formDefinition->smtp_settings['encryption'] ?? 'tls');
                Config::set('mail.from.address', $formDefinition->smtp_settings['from_address'] ?? config('mail.from.address'));

                // Kluczowe: Czyścimy instancję mailera, aby Laravel stworzył ją na nowo z nowymi danymi
                app()->forgetInstances();
                \Illuminate\Support\Facades\Mail::forgetMailers();
            }

            $recipients = explode(',', $formDefinition->emails_to);
            $recipients = array_map('trim', $recipients); // Usuwamy zbędne spacje

            Mail::raw($this->formatMessage($validated), function ($message) use ($formDefinition, $recipients) {
                $message->to($recipients)
                    ->subject($formDefinition->subject ?? 'Nowe zgłoszenie: ' . $formDefinition->name);
            });
        }

        return back()->with('success', $formDefinition->success_message);
    }

    /**
     * Formatuje dane z formularza w czytelną treść wiadomości e-mail.
     */
    protected function formatMessage(array $data): string
    {
        $message = "Otrzymano nowe zgłoszenie z formularza.\n\n";
        $message .= "Szczegóły:\n";
        $message .= str_repeat("-", 30) . "\n";

        foreach ($data as $key => $value) {
            // Zamieniamy klucz techniczny (np. user_email) na czytelniejszy format
            $label = ucfirst(str_replace(['_', '-'], ' ', $key));

            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $message .= "{$label}: {$value}\n";
        }

        $message .= str_repeat("-", 30) . "\n";
        $message .= "Wiadomość wygenerowana automatycznie przez system CMS.";

        return $message;
    }
}
