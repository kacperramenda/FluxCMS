# Integracja Stripe - Dokumentacja

## Przegląd

FluxCMS został zintegrowany z bramką płatniczą Stripe, umożliwiając przyjmowanie płatności online kartą, BLIK i Przelewy24.

## Funkcjonalności

- ✅ Płatności kartą kredytową/debetową
- ✅ Płatności BLIK
- ✅ Przelewy24
- ✅ Secure Checkout Session
- ✅ Webhook do automatycznej aktualizacji statusu zamówienia
- ✅ Tryb testowy i produkcyjny
- ✅ Automatyczne przekierowanie po płatności
- ✅ Integracja z systemem zamówień
- ✅ Obsługa metod dostawy w płatności

## Konfiguracja

### 1. Utworzenie konta Stripe

1. Zarejestruj się na https://stripe.com
2. Przejdź do Dashboard
3. W trybie testowym znajdziesz klucze API w sekcji **Developers > API Keys**

### 2. Konfiguracja w panelu administracyjnym

1. Zaloguj się do panelu administracyjnego FluxCMS (`/admin`)
2. Przejdź do **Ustawienia** > zakładka **Integracje**
3. Włącz **Stripe - Płatności Online**
4. Wprowadź dane:
    - **Tryb testowy**: Włącz dla testów (używaj kluczy testowych `pk_test_...` i `sk_test_...`)
    - **Publishable Key**: Klucz publiczny z Stripe Dashboard (np. `pk_test_...` lub `pk_live_...`)
    - **Secret Key**: Klucz prywatny z Stripe Dashboard (np. `sk_test_...` lub `sk_live_...`)
    - **Webhook Secret**: Sekret webhooka (konfiguracja poniżej)

### 3. Konfiguracja Webhooków

Webhooks pozwalają Stripe automatycznie aktualizować status zamówienia po udanej płatności.

#### Lokalne testowanie (development)

1. Zainstaluj Stripe CLI: https://stripe.com/docs/stripe-cli
2. Zaloguj się: `stripe login`
3. Przekieruj webhooks do lokalnego serwera:
    ```bash
    stripe listen --forward-to http://localhost/stripe/webhook
    ```
4. Skopiuj webhook signing secret (zaczyna się od `whsec_...`) i wklej w ustawieniach

#### Produkcja

1. W Stripe Dashboard przejdź do **Developers > Webhooks**
2. Kliknij **Add endpoint**
3. Wprowadź URL: `https://twoja-domena.pl/stripe/webhook`
4. Wybierz zdarzenia do obsługi:
    - `checkout.session.completed`
    - `payment_intent.succeeded`
    - `payment_intent.payment_failed`
5. Skopiuj **Signing secret** i wklej w ustawieniach FluxCMS

### 4. Testowanie płatności

W trybie testowym użyj testowych kart:

- **Udana płatność**: `4242 4242 4242 4242`
- **Wymaga 3D Secure**: `4000 0027 6000 3184`
- **Odrzucona płatność**: `4000 0000 0000 0002`

Użyj dowolnej przyszłej daty ważności (np. `12/34`) i dowolnego CVC (np. `123`).

Więcej testowych kart: https://stripe.com/docs/testing

## Przepływ płatności

1. Klient wypełnia formularz zamówienia na stronie `/checkout`
2. Wybiera metodę płatności "Płatność online (Stripe)"
3. Składa zamówienie - zamówienie jest tworzone w bazie danych ze statusem `unpaid`
4. System tworzy Stripe Checkout Session
5. Klient jest przekierowywany do bezpiecznej strony płatności Stripe
6. Po udanej płatności:
    - Klient wraca na stronę sukcesu (`/checkout/success`)
    - Webhook aktualizuje status zamówienia na `paid` i `processing`
7. Po anulowaniu - klient wraca na `/checkout/cancel`

## Struktura plików

```
app/
├── Http/Controllers/
│   └── StripePaymentController.php      # Kontroler obsługi płatności
├── Services/
│   └── StripePaymentService.php         # Serwis logiki Stripe
└── Models/
    ├── Order.php                        # Dodano pola stripe_session_id, stripe_payment_intent_id
    └── Settings.php                     # Dodano pola konfiguracji Stripe

database/migrations/
├── 2026_02_08_000000_add_stripe_fields_to_settings.php
└── 2026_02_08_000001_add_stripe_fields_to_orders.php

resources/js/Components/PageBlocks/
└── Checkout.vue                         # Frontend z integracją Stripe

routes/
└── web.php                              # Dodano routy Stripe API
```

## API Endpoints

### Publiczne

- `GET /api/stripe/config` - Pobiera konfigurację Stripe (czy włączona, publishable key)
- `POST /api/stripe/create-checkout-session` - Tworzy sesję płatności
- `GET /checkout/success?session_id={id}` - Strona sukcesu po płatności
- `GET /checkout/cancel?order_id={id}` - Strona anulowania płatności

### Webhook

- `POST /stripe/webhook` - Endpoint dla webhooków Stripe (bez autentykacji Laravel)

## Bezpieczeństwo

- ✅ Klucze API są przechowywane w bazie danych (w produkcji rozważ użycie `.env`)
- ✅ Webhooks są weryfikowane przez Stripe Signature
- ✅ Płatności są przetwarzane wyłącznie przez Stripe (PCI-DSS compliant)
- ✅ Secret Key nigdy nie jest wysyłany do frontendu
- ✅ Wszystkie kwoty są weryfikowane po stronie backendu

## Przełączanie trybu testowego na produkcyjny

1. W Stripe Dashboard przełącz się z "Test mode" na "Live mode"
2. Skopiuj klucze produkcyjne (nie mają prefiksu `_test_`)
3. W FluxCMS Admin > Ustawienia > Integracje:
    - Wyłącz "Tryb testowy"
    - Zastąp klucze testowe kluczami produkcyjnymi
    - Zaktualizuj Webhook Secret (endpoint produkcyjny)
4. Przetestuj płatność prawdziwą kartą (zostanie pobrana opłata!)

## Wsparcie i troubleshooting

### Płatność nie przechodzi

- Sprawdź czy Stripe jest włączony w ustawieniach
- Upewnij się, że klucze API są poprawne
- Sprawdź logi Laravel: `storage/logs/laravel.log`
- Sprawdź logi Stripe: Dashboard > Developers > Logs

### Webhook nie działa

- Sprawdź czy webhook secret jest poprawny
- W Stripe Dashboard > Webhooks sprawdź status dostarczenia
- Upewnij się, że endpoint `/stripe/webhook` jest dostępny publicznie
- Sprawdź logi Stripe webhook delivery attempts

### Status zamówienia nie aktualizuje się automatycznie

- Sprawdź konfigurację webhooka
- Zweryfikuj czy webhook secret jest poprawny
- Możesz ręcznie zaktualizować status zamówienia w panelu admin

## Przykładowe dane testowe

```
Karta: 4242 4242 4242 4242
Data ważności: 12/34
CVC: 123
Kod pocztowy: 12345
```

## Dodatkowe zasoby

- Dokumentacja Stripe: https://stripe.com/docs
- Stripe Dashboard: https://dashboard.stripe.com
- Testowe karty: https://stripe.com/docs/testing
- Stripe CLI: https://stripe.com/docs/stripe-cli
