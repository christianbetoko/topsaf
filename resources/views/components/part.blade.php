@props(['page', 'name', 'look' => 'cards', 'tint' => false])
<x-cards :title="$page->text($name.'_title')" :text="$page->text($name.'_text')" :items="$page->text($name.'_title') ? $page->list($name) : []" :look="$look" :tint="$tint" />
