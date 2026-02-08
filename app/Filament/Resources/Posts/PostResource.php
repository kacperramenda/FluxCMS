<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Tables\PostsTable;
use App\Models\Post;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Posts\Schemas\PostForm;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChatBubbleBottomCenterText;

    protected static string | UnitEnum | null $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return settings('enable_blog', true);
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManagePosts() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManagePosts() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManagePosts() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManagePosts() ?? false;
    }

    public static function getModelLabel(): string
    {
        return 'Wpis';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Wpisy';
    }

    public static function getNavigationLabel(): string
    {
        return 'Wpisy';
    }

    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
