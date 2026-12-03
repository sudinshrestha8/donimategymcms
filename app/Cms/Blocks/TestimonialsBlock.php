<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;

class TestimonialsBlock extends Block
{
    public function type(): string
    {
        return 'testimonials';
    }

    public function label(): string
    {
        return 'Member reviews';
    }

    public function description(): string
    {
        return 'Testimonial cards with a star rating and an optional member photo.';
    }

    public function icon(): string
    {
        return 'quote';
    }

    public function fields(): array
    {
        return [
            ...$this->headingFields(),
            Field::repeater('reviews', [
                Field::text('name')->required()->half(),
                Field::text('role')->translatable()->half()->placeholder('Member since 2024'),
                Field::select('rating', ['5' => '5 stars', '4' => '4 stars', '3' => '3 stars'])
                    ->default('5')
                    ->required()
                    ->half(),
                Field::image('photo')->half(),
                Field::textarea('quote', 3)->translatable()->required()->max(600),
            ])->label('Reviews')->max(12)->reorderable(),
        ];
    }
}
