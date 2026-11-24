<?php

namespace App\Cms;

use UnexpectedValueException;

final class RichTextCss
{
    public const string IDENTIFIER = '[-_a-zA-Z][-_a-zA-Z0-9]*';

    private const array PROPERTIES = [
        'align-content', 'align-items', 'align-self', 'aspect-ratio', 'background',
        'background-color', 'background-image', 'background-position', 'background-repeat',
        'background-size', 'border', 'border-bottom', 'border-collapse', 'border-color',
        'border-left', 'border-radius', 'border-right', 'border-spacing', 'border-style',
        'border-top', 'border-width', 'bottom', 'box-shadow', 'box-sizing', 'color',
        'column-gap', 'content', 'cursor', 'display', 'filter', 'flex', 'flex-basis',
        'flex-direction', 'flex-grow', 'flex-shrink', 'flex-wrap', 'font-family',
        'font-size', 'font-style', 'font-weight', 'gap', 'grid-auto-columns', 'grid-auto-flow',
        'grid-auto-rows', 'grid-column', 'grid-row', 'grid-template-areas',
        'grid-template-columns', 'grid-template-rows', 'height', 'inset', 'justify-content',
        'justify-items', 'justify-self', 'left', 'letter-spacing', 'line-height',
        'list-style-type', 'margin', 'margin-block', 'margin-bottom', 'margin-inline',
        'margin-left', 'margin-right', 'margin-top', 'max-height', 'max-width', 'min-height',
        'min-width', 'object-fit', 'object-position', 'opacity', 'order', 'outline',
        'outline-offset', 'overflow', 'overflow-wrap', 'overflow-x', 'overflow-y',
        'padding', 'padding-block', 'padding-bottom', 'padding-inline', 'padding-left',
        'padding-right', 'padding-top', 'place-content', 'place-items', 'place-self', 'position',
        'right', 'row-gap', 'text-align', 'text-decoration', 'text-overflow', 'text-shadow',
        'text-transform', 'top', 'transform', 'transform-origin', 'transition',
        'transition-delay', 'transition-duration', 'transition-property', 'transition-timing-function',
        'vertical-align', 'white-space', 'width', 'word-break', 'z-index',
    ];

    private const array FUNCTIONS = [
        'blur', 'brightness', 'calc', 'clamp', 'color-mix', 'conic-gradient', 'contrast',
        'cubic-bezier', 'drop-shadow', 'fit-content', 'grayscale', 'hsl', 'hsla', 'lab', 'lch',
        'linear-gradient', 'max', 'min', 'minmax', 'oklab', 'oklch', 'radial-gradient', 'repeat',
        'repeating-linear-gradient', 'repeating-radial-gradient', 'rgb', 'rgba', 'rotate',
        'scale', 'scalex', 'scaley', 'skew', 'skewx', 'skewy', 'steps', 'translate', 'translatex',
        'translatey', 'var',
    ];

    private const string DECLARATION_ERROR = 'The :attribute CSS contains an unsupported property, value or resource.';

    private const string INCOMPLETE_RULE = 'The :attribute CSS has an incomplete rule.';

    public static function allowsDeclarations(string $declarations): bool
    {
        foreach (explode(';', $declarations) as $declaration) {
            if (trim($declaration) === '') {
                continue;
            }

            [$property, $value] = array_pad(explode(':', $declaration, 2), 2, '');
            $property = strtolower(trim($property));
            $value = rtrim(preg_replace('/!\s*important\s*$/iD', '', trim($value)) ?? '');

            if ((! in_array($property, self::PROPERTIES, true) && preg_match('/^--'.self::IDENTIFIER.'$/D', $property) !== 1)
                || ! self::allowsValue($value)
                || ($property === 'position' && ! in_array(strtolower($value), ['absolute', 'relative', 'static', 'sticky'], true))) {
                return false;
            }
        }

        return true;
    }

    private static function allowsValue(string $value): bool
    {
        if ($value === '' || preg_match('~[<>{};\\\\]~', $value) === 1 || str_contains($value, '/*')) {
            return false;
        }

        // Check bare tokens separately from quoted content and font names.
        $bare = preg_replace('~"[^"\r\n]*"|\'[^\'\r\n]*\'~', '""', $value) ?? '';
        if (preg_match('~^(?:[a-z0-9#.,%() +*/_\t\r\n-]|"")+$~iD', $bare) !== 1
            || ! self::balancedParentheses($bare)) {
            return false;
        }

        preg_match_all('/([a-z-][a-z0-9-]*)\(/i', $bare, $functions);

        return array_diff(array_map('strtolower', $functions[1]), self::FUNCTIONS) === [];
    }

    public static function scoped(string $stylesheet, string $scope): string
    {
        if (strlen($stylesheet) > 50000) {
            throw new UnexpectedValueException('The :attribute CSS is too long.');
        }

        $stylesheet = trim(preg_replace('~/\*.*?\*/~s', ' ', $stylesheet) ?? '');

        return self::rules($stylesheet, $scope, 0);
    }

    private static function rules(string &$stylesheet, string $scope, int $depth): string
    {
        $rules = [];

        while ($stylesheet !== '') {
            if ($depth > 0 && str_starts_with($stylesheet, '}')) {
                $stylesheet = ltrim(substr($stylesheet, 1));

                return implode("\n", $rules);
            }

            $opening = strpos($stylesheet, '{');
            if ($opening === false) {
                throw new UnexpectedValueException(self::INCOMPLETE_RULE);
            }

            $header = trim(substr($stylesheet, 0, $opening));
            $stylesheet = ltrim(substr($stylesheet, $opening + 1));

            if (str_starts_with($header, '@')) {
                if ($depth >= 3 || preg_match('/^@media\s+[a-z0-9():.,%+\/\s-]+$/iD', $header) !== 1
                    || ! self::balancedParentheses($header)) {
                    throw new UnexpectedValueException('The :attribute CSS supports @media rules for this section.');
                }

                $rules[] = $header.' {'.self::rules($stylesheet, $scope, $depth + 1).'}';

                continue;
            }

            $closing = strpos($stylesheet, '}');
            if ($closing === false) {
                throw new UnexpectedValueException(self::INCOMPLETE_RULE);
            }

            $declarations = trim(substr($stylesheet, 0, $closing));
            if (! self::allowsDeclarations($declarations)) {
                throw new UnexpectedValueException(self::DECLARATION_ERROR);
            }

            $selectors = array_map(fn (string $selector): string => self::selector(trim($selector), $scope), explode(',', $header));
            $rules[] = implode(', ', $selectors).' {'.$declarations.'}';
            $stylesheet = ltrim(substr($stylesheet, $closing + 1));
        }

        if ($depth > 0) {
            throw new UnexpectedValueException(self::INCOMPLETE_RULE);
        }

        return implode("\n", $rules);
    }

    private static function selector(string $selector, string $scope): string
    {
        $join = ' ';

        if (preg_match('/^(?:html(?:\s+body)?|body|:root|:scope)(?=$|\s|>)/i', $selector, $root) === 1) {
            $selector = ltrim(substr($selector, strlen($root[0])));
            if ($selector === '') {
                return $scope;
            }

            if (str_starts_with($selector, '>')) {
                $selector = ltrim(substr($selector, 1));
                $join = ' > ';
            }
        }

        $modifier = '(?:[.#]'.self::IDENTIFIER
            .'|::(?:before|after|marker)'
            .'|:(?:active|disabled|empty|enabled|first-child|first-of-type|focus|focus-visible|focus-within|hover|last-child|last-of-type|only-child)'
            .'|:nth-(?:child|of-type)\((?:odd|even|[0-9n +\-]+)\))';
        $compound = '(?:(?:[a-z][a-z0-9-]*|\*)'.$modifier.'*|'.$modifier.'+)';

        if (preg_match('/^'.$compound.'(?:(?:\s*[>+~]\s*|\s+)'.$compound.')*$/iD', $selector) !== 1) {
            throw new UnexpectedValueException('The :attribute CSS contains an unsupported selector.');
        }

        $selector = preg_replace_callback('/([.#])('.self::IDENTIFIER.')/', static function (array $match): string {
            return $match[1] === '.'
                ? '[data-cms-class~="'.$match[2].'"]'
                : ':is(#'.$match[2].', [data-cms-id="'.$match[2].'"])';
        }, $selector);

        return $scope.$join.$selector;
    }

    private static function balancedParentheses(string $value): bool
    {
        $depth = 0;

        foreach (str_split($value) as $character) {
            if ($character === '(') {
                $depth++;
            } elseif ($character === ')' && --$depth < 0) {
                return false;
            }
        }

        return $depth === 0;
    }
}
