<?php

namespace App\Cms\Fields;

enum FieldType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case RichText = 'rich_text';
    case Slug = 'slug';
    case Number = 'number';
    case Toggle = 'toggle';
    case Select = 'select';
    case Color = 'color';
    case Image = 'image';
    case Url = 'url';
    case Icon = 'icon';
    case Datetime = 'datetime';
    case Repeater = 'repeater';
}
