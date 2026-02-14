# Component Type Comments Guide

This guide shows how to add type comments to your Vue components so `php artisan cms:sync` correctly detects field types and Polish labels.

## How It Works

Add comments after prop definitions with `type` and `name` attributes:

```vue
<script setup>
const props = defineProps({
    title: String, // name: Tytuł
    content: String, // type: rich_text | name: Treść
    backgroundImage: String, // type: image | name: Zdjęcie tła
    textColor: { type: String, default: "#fff" }, // type: color | name: Kolor tekstu
});
</script>
```

## Comment Syntax

**Format:** `// type: field_type | name: Polish Label`

- `type:` - Field type (optional if auto-detected)
- `name:` - Polish label to display in Filament (optional)
- Use `|` to separate type and name

**Examples:**

```javascript
title: String, // name: Tytuł
content: String, // type: rich_text | name: Treść
logo: String, // type: image | name: Logo
isPublished: Boolean, // name: Opublikowany
```

## Supported Type Comments

### Rich Text Editor

Use for WYSIWYG content:

```javascript
content: String, // type: rich_text
```

### Image Upload

Use for image fields:

```javascript
logo: String, // type: image
backgroundImage: String, // type: image
thumbnail: String, // type: image
```

### Color Picker

Use for color fields:

```javascript
textColor: String, // type: color
backgroundColor: String, // type: color
```

### Other Types

```javascript
description: String, // type: textarea
isPublished: Boolean, // type: toggle
alignment: String, // type: select
```

## Auto-Detection Rules

If you don't add a type comment, the sync command will auto-detect based on field name:

### Images (auto → `image`)

Field names containing: `image`, `photo`, `bg`, `background`, `banner`, `thumbnail`, `src`

### Colors (auto → `color`)

Field names containing: `color`

### Rich Text (auto → `rich_text`)

Field names: `content`, `body`, or containing `html`, `wysiwyg`

### Textarea (auto → `textarea`)

Field names containing: `description`, `subtitle`, `intro`, `summary`

### Toggle (auto → `toggle`)

**Vue type: `Boolean`** - automatically detected as checkbox/toggle

Boolean props are automatically detected and rendered as checkboxes in the visual builder:

```javascript
showSearch: Boolean, // name: Pokaż wyszukiwarkę
pagination: Boolean, // name: Paginacja
isPublished: Boolean, // type: toggle (optional, already auto-detected)

// Also works with array or object syntax:
show_date: [Boolean, String, Number], // name: Pokaż datę
isActive: { type: Boolean, default: false }, // name: Aktywny
```

**Note:** You don't need to add `// type: toggle` for Boolean props - it's automatic!

### Select (auto → `select`)

Field names: `alignment` or containing `opacity`

### Default (auto → `text`)

Everything else becomes a text input

## Component Metadata

Add metadata at the top of your component file:

```vue
<!-- 
component_name: "Custom Hero Section"
category: "hero"
-->

<script setup>
// ... your component
</script>
```

## Example: Complete Component

```vue
<!-- 
component_name: "Feature Section"
category: "content"
-->

<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    title: String,
    subtitle: String,
    content: String, // type: rich_text
    image: String, // type: image
    ctaText: String,
    ctaLink: String,
    backgroundColor: String, // type: color
    textColor: String, // type: color
    isFullWidth: Boolean, // type: toggle
});
</script>

<template>
    <section :style="{ backgroundColor, color: textColor }">
        <div :class="{ 'container mx-auto': !isFullWidth }">
            <h2>{{ title }}</h2>
            <p>{{ subtitle }}</p>
            <div v-html="content"></div>
            <img :src="`/storage/${image}`" />
            <Link v-if="ctaText" :href="ctaLink">{{ ctaText }}</Link>
        </div>
    </section>
</template>
```

## Global Fields (Automatically Added)

The visual builder automatically adds these fields to every component:

### Styling & Layout

- `is_container` (toggle) - Wrap in container
- `text_color` (color) - Text color
- `background_color` (color) - Background color
- `background_image` (image) - Background image

### Spacing

- `paddingTop`, `paddingRight`, `paddingBottom`, `paddingLeft` (text)
- `marginTop`, `marginRight`, `marginBottom`, `marginLeft` (text)

These are applied via the `BlockWrapper` component automatically.

## Running the Sync

After adding/updating components:

```bash
php artisan cms:sync
```

This will:

1. Scan all `.vue` files in `resources/js/Components/PageBlocks/`
2. Extract component metadata
3. Parse props and their types
4. Update the database with field definitions
5. Add global styling fields automatically

## Troubleshooting

**Field not showing in Filament?**

- Check if type comment is correct
- Run `php artisan cms:sync` again
- Check database: `Component::find(1)->fields_definition`

**Rich text not working in visual builder?**

- Type must be exactly `rich_text` (not `rich_editor`)
- Component should use `v-html` to render content

**Image upload not working?**

- Type must be `image`
- Storage link must exist: `php artisan storage:link`

**Colors not showing color picker?**

- Type must be `color` (not `colorPicker`)
