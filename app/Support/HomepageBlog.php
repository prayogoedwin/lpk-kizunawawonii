<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Collection;

class HomepageBlog
{
    /**
     * @param  Collection<int, Post>  $posts
     */
    public static function apply(string $html, Collection $posts): string
    {
        $cards = '';

        foreach ($posts as $post) {
            $cards .= self::card($post);
        }

        $html = BilingualMarkup::replaceDiv($html, '<div class="posts">', '<div class="posts">'.$cards.'</div>');
        $html = (string) preg_replace('/<dialog class="dlg" id="blog-[^"]+"[^>]*>.*?<\/dialog>/s', '', $html);

        $dialogs = '';

        foreach ($posts as $post) {
            $dialogs .= self::dialog($post);
        }

        $marker = '<dialog class="lb"';
        $at = strpos($html, $marker);

        if ($at === false) {
            return $html.$dialogs;
        }

        return substr($html, 0, $at).$dialogs.substr($html, $at);
    }

    private static function card(Post $post): string
    {
        $image = $post->image_url
            ? '<div class="ph"><img src="'.e($post->image_url).'" alt="" loading="lazy" onerror="this.remove()"></div>'
            : '';

        return '<article class="post">'
            .$image
            .'<time datetime="'.e($post->published_at?->toDateString()).'">'.BilingualMarkup::pair($post->dateLabelId(), $post->dateLabelJa()).'</time>'
            .'<h3><a href="#'.e($post->dialogId()).'">'.BilingualMarkup::pair($post->title_id, $post->title_ja).'</a></h3>'
            .'<p>'.BilingualMarkup::pair($post->excerpt_id, $post->excerpt_ja).'</p>'
            .'<span class="more" aria-hidden="true">'.BilingualMarkup::pair('Baca artikel', '記事を読む').'</span>'
            .'</article>';
    }

    private static function dialog(Post $post): string
    {
        $id = e($post->dialogId());
        $image = $post->image_url
            ? '<img src="'.e($post->image_url).'" alt="" loading="lazy" onerror="this.remove()">'
            : '';

        return '<dialog class="dlg" id="'.$id.'" aria-labelledby="'.$id.'-t">'
            .'<div class="bar"><button class="x" type="button" data-close aria-label="Tutup / 閉じる"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M5 5 19 19M19 5 5 19" stroke="currentColor" stroke-width="2.5"/></svg></button></div>'
            .'<div class="in">'
            .'<time datetime="'.e($post->published_at?->toDateString()).'">'.BilingualMarkup::pair($post->dateLabelId(), $post->dateLabelJa()).'</time>'
            .'<h2 class="slant" id="'.$id.'-t">'.BilingualMarkup::pair($post->title_id, $post->title_ja).'</h2>'
            .$image
            .'<div class="txt">'.BilingualMarkup::html($post->body_id, $post->body_ja).'</div>'
            .'<div class="acts"><a class="btn" href="https://wa.me/6285266668894" target="_blank" rel="noopener">'.BilingualMarkup::pair('Tanya lewat WhatsApp', 'WhatsAppで相談する').'</a></div>'
            .'</div></dialog>';
    }
}
