<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'title_highlight_color',
        'image',
        'button_one_text',
        'button_one_url',
        'button_two_text',
        'button_two_url',
    ];

    /**
     * Get the formatted title with highlighted text.
     *
     * @return string
     */
    public function getFormattedTitleAttribute(): string
    {
        $title = htmlspecialchars($this->title ?? '', ENT_QUOTES, 'UTF-8');
        $color = htmlspecialchars($this->title_highlight_color ?? '#000000', ENT_QUOTES, 'UTF-8');

        return preg_replace_callback(
            '/\[(.*?)\]/',
            function ($matches) use ($color) {
                $highlightedText = htmlspecialchars($matches[1], ENT_QUOTES, 'UTF-8');
                return "<span style=\"color: {$color}\">{$highlightedText}</span>";
            },
            $title
        );
    }
}
