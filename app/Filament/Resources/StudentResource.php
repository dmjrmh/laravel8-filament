<?php

namespace App\Filament\Resources;

use App\Filament\Roles;
use Filament\Resources\Resource;
use Filament\Resources\Forms\Form;
use Filament\Resources\Tables\Table;
use Filament\Resources\Tables\Filter;
use Filament\Resources\Tables\Columns;
use Filament\Resources\Forms\Components;
use Filament\Resources\Forms\Components\Select;
use App\Filament\Resources\StudentResource\Pages;
use Filament\Resources\Forms\Components\TextInput;
use App\Filament\Resources\StudentResource\RelationManagers;
use Filament\Resources\Tables\Columns\Text;

class StudentResource extends Resource
{
  public static $icon = 'heroicon-o-collection';

  public static function form(Form $form)
  {
    return $form
      ->schema([
        TextInput::make('nim')->required(),
        TextInput::make('name')->required(),
        Select::make('faculty')->options([
          'Engineering' => 'Engineering',
          'Medicine' => 'Medicine',
          'Law' => 'Law',
          'Business' => 'Business',
          'Arts' => 'Arts'
        ])->required()
      ])
      ->columns(2);
  }

  public static function table(Table $table)
  {
    return $table
      ->columns([
        Text::make('nim')->label('NIM')->sortable()->searchable(),
        Text::make('name')->label('Name')->sortable()->searchable(),
        Text::make('faculty')->label('Faculty')->sortable()->searchable(),
        Text::make('created_at')->label('Created At')->dateTime()->sortable(),
      ])
      ->filters([
        //
      ]);
  }

  public static function relations()
  {
    return [
      //
    ];
  }

  public static function routes()
  {
    return [
      Pages\ListStudents::routeTo('/', 'index'),
      Pages\CreateStudent::routeTo('/create', 'create'),
      Pages\EditStudent::routeTo('/{record}/edit', 'edit'),
    ];
  }
}
