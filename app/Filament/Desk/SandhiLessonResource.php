<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SandhiLessonResource\Pages;
use App\Models\SandhiLesson;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SandhiLessonResource extends Resource
{
    protected static ?string $model = SandhiLesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Sanskrit';

    protected static ?string $modelLabel = 'Sanskrit Learning';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('lesson_title')->label('Lesson')->required()->maxLength(180),
                Forms\Components\TextInput::make('topic_name')->label('Topic')->required()->maxLength(180),
                Forms\Components\DatePicker::make('taught_on')->label('Taught'),
                Forms\Components\TextInput::make('homework')->label('Homework')->required()->maxLength(180),
                Forms\Components\Select::make('level')->label('Level')->options(['varna' => 'Varna', 'sandhi' => 'Sandhi', 'shabda' => 'Shabda', 'sloka' => 'Sloka'])->required(),
                Forms\Components\Toggle::make('ready')->label('Ready'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lesson_title')->label('Lesson')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('topic_name')->label('Topic')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('taught_on')->label('Taught')->date()->sortable(),
                Tables\Columns\TextColumn::make('homework')->label('Homework')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('level')->label('Level')->badge()->searchable(),
                Tables\Columns\IconColumn::make('ready')->label('Ready')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
