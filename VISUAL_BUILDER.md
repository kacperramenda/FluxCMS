# Visual Page Builder

A powerful visual page builder for FluxCMS inspired by Elementor and Gutenberg.

## Features

### Three-Panel Layout

1. **Left Sidebar - Components Panel**
    - Browse and search available components
    - View current page structure
    - Drag to reorder blocks
    - Quick add/delete actions

2. **Center Panel - Live Preview**
    - Real-time preview of your page
    - Responsive viewport switching (Desktop, Tablet, Mobile)
    - Zoom controls (50% - 200%)
    - Click to select blocks

3. **Right Sidebar - Properties Editor**
    - Edit selected block properties
    - Auto-save functionality
    - Dynamic form fields based on component schema

## How to Use

### Accessing the Visual Builder

1. Navigate to the Filament admin panel
2. Go to Pages > Select a page to edit
3. Click the **"Visual Builder"** button in the header
4. The visual builder will open in a new tab

### Adding Components

1. Click the **"Add Components"** tab in the left sidebar
2. Browse components by category
3. Use the search bar to find specific components
4. Click on any component to add it to your page

### Managing Blocks

**Select a Block:**

- Click on any block in the preview area
- Or click on it in the "Page Blocks" list

**Reorder Blocks:**

- Use the up/down arrow buttons in the blocks list
- Or drag and drop (if implemented)

**Delete a Block:**

- Click the trash icon next to the block
- Confirm deletion in the dialog

### Editing Block Properties

1. Select a block by clicking it
2. The right sidebar will show editable fields
3. Make your changes - they auto-update in the preview
4. Changes are NOT saved until you click "Save Changes"

### Responsive Preview

Switch between device views using the toolbar:

- **Desktop** - Full width
- **Tablet** - 768px width
- **Mobile** - 375px width

### Zoom Controls

Adjust the preview scale for better visibility:

- Zoom In: Click the + button
- Zoom Out: Click the - button
- Reset: Click the percentage display

### Saving Your Work

1. Make all desired changes
2. Click **"Save Changes"** in the header
3. Wait for confirmation message
4. Changes are now persisted to the database

### Exiting the Builder

- Click **"Exit"** button to close the visual builder tab
- Or simply close the browser tab

## Technical Details

### File Structure

```
resources/js/
├── Pages/
│   └── VisualBuilder.vue          # Main builder page
└── Components/
    └── VisualBuilder/
        ├── ComponentsList.vue      # Left sidebar
        ├── ComponentEditor.vue     # Right sidebar
        └── PreviewPanel.vue        # Center preview

app/Http/Controllers/
└── VisualBuilderController.php    # Backend controller

routes/
└── web.php                         # Routes configuration
```

### API Endpoints

- `GET /admin/visual-builder/{page}` - Load visual builder
- `POST /api/visual-builder/{page}` - Save page content

### Component Schema

Components must define a schema in the database for the editor to generate form fields:

```php
[
    [
        'name' => 'title',
        'label' => 'Title',
        'type' => 'text',
        'required' => true,
        'placeholder' => 'Enter title...',
    ],
    [
        'name' => 'description',
        'label' => 'Description',
        'type' => 'textarea',
        'helperText' => 'Optional description text',
    ],
    // ... more fields
]
```

### Supported Field Types

- `text` - Single line text input
- `textarea` - Multi-line text input
- `number` - Numeric input
- `email` - Email input
- `url` - URL input
- `date` - Date picker
- `checkbox` / `toggle` - Boolean checkbox
- `select` - Dropdown selection
- `color` / `colorPicker` - Color picker
- `richEditor` - Rich text editor
- `markdown` - Markdown editor

## Best Practices

1. **Save Frequently** - Use the save button regularly to avoid losing work
2. **Test Responsively** - Check your page in all viewport sizes
3. **Use Meaningful Names** - Name your components clearly for easy identification
4. **Component Organization** - Use categories to organize components logically

## Troubleshooting

### Component Not Displaying

- Ensure the Vue component file exists in `resources/js/Components/PageBlocks/`
- Check that the component name matches exactly
- Verify the component is properly registered

### Changes Not Saving

- Check browser console for errors
- Verify API endpoint is accessible
- Ensure you have proper permissions

### Preview Not Updating

- Click the block again to refresh
- Check for JavaScript errors in console
- Try saving and reloading the builder

## Future Enhancements

- Drag and drop reordering
- Undo/Redo functionality
- Copy/Paste blocks
- Block templates
- History timeline
- Keyboard shortcuts
- Advanced grid system
