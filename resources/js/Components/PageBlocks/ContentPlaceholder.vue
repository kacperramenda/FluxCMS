<!-- 
component_name: "Treść strony"
category: "Szablon"    
-->
<script setup>
// This is a special placeholder component used in templates
// It marks where the page content should be inserted
// In the Visual Builder for templates, it shows as a placeholder
// In the Visual Builder for pages, it's replaced with the actual page content
</script>

<template>
    <div
        class="
            min-h-[200px]
            flex
            items-center
            justify-center
            border-2 border-dashed border-gray-300
            bg-gray-50
            rounded-lg
            p-8
        "
    >
        <div class="text-center">
            <svg
                class="mx-auto h-12 w-12 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">
                Treść strony
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                W tym miejscu będzie wyświetlana zawartość strony
            </p>
        </div>
    </div>
</template>
