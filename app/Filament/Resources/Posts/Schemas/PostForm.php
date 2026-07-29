<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Grid::make(['default' => 1, 'md' => 3])
                    ->schema([
                        // KOLOM KIRI
                        \Filament\Schemas\Components\Group::make()
                            ->schema([
                                // Section tanpa judul untuk title dan slug
                                \Filament\Schemas\Components\Section::make()
                                    ->schema([
                                        \Filament\Forms\Components\TextInput::make('title')
                                            ->label('Judul')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (callable $set, ?string $state) {
                                                $set('slug', \Illuminate\Support\Str::slug($state));
                                            })
                                            ->extraInputAttributes(['style' => 'font-size: 1.25rem; font-weight: 600;']),
                                        \Filament\Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->prefix('/blog/')
                                            ->extraInputAttributes(['style' => 'font-size: 0.8rem;']),
                                    ]),

                                // Section "Konten"
                                // Section "Konten"
                                \Filament\Schemas\Components\Section::make()
                                    ->schema([
                                        \Filament\Forms\Components\RichEditor::make('content')
                                            ->label('Konten')
                                            ->required()
                                            ->extraInputAttributes(['style' => 'min-height: 400px;'])
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'link',
                                                'bulletList',
                                                'orderedList',
                                                'h2',
                                                'h3',
                                                'blockquote',
                                                'attachFiles',
                                            ]),
                                    ]),

                                // Section "Ringkasan"
                                \Filament\Schemas\Components\Section::make()
                                    ->schema([
                                        \Filament\Forms\Components\Textarea::make('excerpt')
                                            ->label('Ringkasan')
                                            ->rows(3)
                                            ->nullable()
                                            ->helperText('Ringkasan singkat, tampil di listing blog'),
                                    ]),
                            ])
                            ->columnSpan(['default' => 1, 'md' => 2]),

                        // KOLOM KANAN
                        \Filament\Schemas\Components\Group::make()
                            ->schema([
                                // Section "Publikasi"
                                \Filament\Schemas\Components\Section::make('Publikasi')
                                    ->schema([
                                        \Filament\Forms\Components\Select::make('status')
                                            ->label('Status')
                                            ->options([
                                                'draft' => 'Draft',
                                                'published' => 'Published',
                                            ])
                                            ->required()
                                            ->default('draft')
                                            ->live(),
                                        \Filament\Forms\Components\DateTimePicker::make('published_at')
                                            ->label('Tanggal Publikasi')
                                            ->nullable()
                                            ->helperText('Kosongkan untuk publish langsung saat status diubah ke Published. Isi tanggal di masa depan untuk jadwal publish otomatis.')
                                            ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('status') === 'published'),
                                    ]),

                                // Section "Gambar Utama"
                                \Filament\Schemas\Components\Section::make()
                                    ->schema([
                                        \Filament\Forms\Components\FileUpload::make('featured_image')
                                            ->label('Gambar Utama')
                                            ->image()
                                            ->directory('blog/featured')
                                            ->imageEditor()
                                            ->maxSize(512000) // 500MB, virtually unlimited
                                            ->nullable(),
                                    ]),

                                // Section "Kategori & Tag"
                                \Filament\Schemas\Components\Section::make('Kategori & Tag')
                                    ->schema([
                                        \Filament\Forms\Components\Select::make('category_id')
                                            ->label('Kategori')
                                            ->relationship('category', 'name')
                                            ->required()
                                            ->searchable()
                                            ->preload(),
                                        \Filament\Forms\Components\Select::make('tags')
                                            ->label('Tag')
                                            ->relationship('tags', 'name')
                                            ->multiple()
                                            ->searchable()
                                            ->preload()
                                            ->createOptionForm([
                                                \Filament\Forms\Components\TextInput::make('name')
                                                    ->required(),
                                            ]),
                                    ]),

                                // Section "SEO"
                                \Filament\Schemas\Components\Section::make('SEO')
                                    ->schema([
                                        \Filament\Forms\Components\TextInput::make('meta_title')
                                            ->nullable()
                                            ->live(onBlur: true)
                                            ->hint(fn (?string $state): string => mb_strlen($state ?? '') . ' / 60 karakter')
                                            ->placeholder('Kosongkan untuk otomatis memakai judul artikel'),
                                        \Filament\Forms\Components\Textarea::make('meta_description')
                                            ->rows(2)
                                            ->nullable()
                                            ->live(onBlur: true)
                                            ->hint(fn (?string $state): string => mb_strlen($state ?? '') . ' / 160 karakter')
                                            ->placeholder('Kosongkan untuk otomatis memakai ringkasan/excerpt'),
                                        \Filament\Forms\Components\FileUpload::make('og_image')
                                            ->image()
                                            ->directory('blog/og')
                                            ->nullable()
                                            ->helperText('Kosongkan untuk otomatis memakai featured image'),
                                    ])
                                    ->collapsed(),
                            ])
                            ->columnSpan(['default' => 1, 'md' => 1]),
                    ])
                    ->columnSpan('full'),
            ]);
    }
}
