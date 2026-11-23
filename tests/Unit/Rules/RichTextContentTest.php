<?php

use App\Rules\RichTextContent;

/**
 * @return list<string> the validation messages, empty when the value passes
 */
function richTextErrors(mixed $value, int $maxLength = 50000, bool $required = false): array
{
    $errors = [];

    (new RichTextContent($maxLength, $required))->validate('body', $value, function (string $message) use (&$errors): void {
        $errors[] = $message;
    });

    return $errors;
}

/**
 * @param  list<array<string, mixed>>  $marks
 * @return array<string, mixed>
 */
function paragraphNode(string $text, ?string $align = null, array $marks = []): array
{
    return [
        'type' => 'paragraph',
        'attrs' => ['textAlign' => $align],
        'content' => [['type' => 'text', 'text' => $text, ...($marks === [] ? [] : ['marks' => $marks])]],
    ];
}

/**
 * @return array<string, mixed>
 */
function bulletListNode(array ...$items): array
{
    return ['type' => 'bulletList', 'content' => array_map(fn (array $content): array => ['type' => 'listItem', 'content' => $content], $items)];
}

test('formatting produced by the editor is accepted', function (string $value) {
    expect(richTextErrors($value, required: true))->toBe([]);
})->with([
    'legacy plain text' => "First paragraph\nsecond line\n\n- One\n- Two",
    'bold, italic and line break' => fn () => richTextDocument([[
        'type' => 'paragraph',
        'attrs' => ['textAlign' => null],
        'content' => [
            ['type' => 'text', 'text' => 'Bold', 'marks' => [['type' => 'bold'], ['type' => 'italic']]],
            ['type' => 'hardBreak'],
            ['type' => 'text', 'text' => 'next line'],
        ],
    ]]),
    'every alignment' => fn () => richTextDocument(array_map(
        fn (string $align): array => paragraphNode("Aligned {$align}", $align),
        ['left', 'center', 'right', 'justify'],
    )),
    'Nepali justified text' => fn () => richTextDocument([paragraphNode('नेपाली पाठ', 'justify')]),
    'nested bulleted and numbered lists' => fn () => richTextDocument([
        bulletListNode([paragraphNode('Item'), [
            'type' => 'orderedList',
            'attrs' => ['start' => 3, 'type' => null],
            'content' => [['type' => 'listItem', 'content' => [paragraphNode('Nested')]]],
        ]]),
    ]),
    'safe links' => fn () => richTextDocument(array_map(
        fn (string $href): array => paragraphNode('Link', marks: [[
            'type' => 'link',
            'attrs' => ['href' => $href, 'target' => null, 'rel' => null, 'class' => null, 'title' => null],
        ]]),
        ['/contact', '#team', 'https://example.com', 'mailto:info@example.com', 'tel:+97714000000'],
    )),
]);

test('unsupported formatting and unsafe links are rejected', function (string $value, string $message) {
    expect(richTextErrors($value))->toBe([$message]);
})->with([
    'heading node' => [
        fn () => richTextDocument([['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['type' => 'text', 'text' => 'Title']]]]),
        'The :attribute contains unsupported formatting.',
    ],
    'underline mark' => [
        fn () => richTextDocument([paragraphNode('Text', marks: [['type' => 'underline']])]),
        'The :attribute contains unsupported formatting.',
    ],
    'inline style attribute' => [
        fn () => richTextDocument([['type' => 'paragraph', 'attrs' => ['style' => 'color:red'], 'content' => [['type' => 'text', 'text' => 'Text']]]]),
        'The :attribute contains unsupported formatting.',
    ],
    'unknown alignment' => [
        fn () => richTextDocument([paragraphNode('Text', 'middle')]),
        'The :attribute contains an unsupported text alignment.',
    ],
    'javascript link' => [
        fn () => richTextDocument([paragraphNode('Click', marks: [['type' => 'link', 'attrs' => ['href' => 'javascript:alert(1)']]])]),
        'The :attribute contains an unsafe link. Links must be a relative path or an http, https, mailto or tel link.',
    ],
    'obfuscated data link' => [
        fn () => richTextDocument([paragraphNode('Click', marks: [['type' => 'link', 'attrs' => ['href' => " da\tta:text/html,<script>alert(1)</script>"]]])]),
        'The :attribute contains an unsafe link. Links must be a relative path or an http, https, mailto or tel link.',
    ],
    'unsupported version' => [
        json_encode(['format' => 'tiptap', 'version' => 2, 'doc' => ['type' => 'doc', 'content' => []]]),
        'The :attribute uses an unsupported content format.',
    ],
    'lists nested four levels deep' => [
        fn () => richTextDocument([bulletListNode([paragraphNode('1'), bulletListNode([paragraphNode('2'), bulletListNode([paragraphNode('3'), bulletListNode([paragraphNode('4')])])])])]),
        'The :attribute may not nest lists more than 3 levels deep.',
    ],
]);

test('documents are limited by their visible text length', function () {
    expect(richTextErrors(richTextDocument([paragraphNode('123456', marks: [['type' => 'bold']])]), maxLength: 5))
        ->toBe(['The :attribute may not be greater than 5 characters.'])
        ->and(richTextErrors(richTextDocument([paragraphNode('12345', marks: [['type' => 'bold']])]), maxLength: 5))
        ->toBe([]);
});

test('documents are limited in how many nodes they contain', function () {
    $paragraphs = array_fill(0, 2600, paragraphNode('x'));

    expect(richTextErrors(richTextDocument($paragraphs)))
        ->toBe(['The :attribute contains too much formatting. Split it into smaller sections.']);
});

test('visually empty documents are rejected', function (bool $required, string $message) {
    $empty = richTextDocument([
        ['type' => 'paragraph', 'attrs' => ['textAlign' => null]],
        paragraphNode('   ', 'center'),
        bulletListNode([['type' => 'paragraph']]),
    ]);

    expect(richTextErrors($empty, required: $required))->toBe([$message]);
})->with([
    'required field' => [true, 'The :attribute field is required.'],
    'optional field' => [false, 'The :attribute must contain text or be left empty.'],
]);
