<?php

namespace App\Support;

use App\Models\AlurStep;
use App\Models\ContactSetting;
use App\Models\FooterLink;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\PartnerCampus;
use App\Models\Program;
use Illuminate\Support\Collection;

class HomepageSections
{
    /**
     * @param  Collection<int, Program>  $programs
     */
    public static function programs(string $html, Collection $programs): string
    {
        $cards = '';

        foreach ($programs as $program) {
            $cards .= self::card($program);
        }

        $html = BilingualMarkup::replaceDiv($html, '<div class="cards">', '<div class="cards">'.$cards.'</div>');
        $html = (string) preg_replace('/<dialog class="dlg" id="program-[^"]+"[^>]*>.*?<\/dialog>/s', '', $html);

        $dialogs = '';

        foreach ($programs as $program) {
            $dialogs .= self::dialog($program);
        }

        $marker = '<dialog class="lb"';
        $at = strpos($html, $marker);

        if ($at === false) {
            return $html.$dialogs;
        }

        return substr($html, 0, $at).$dialogs.substr($html, $at);
    }

    /**
     * @param  Collection<int, AlurStep>  $steps
     */
    public static function alur(string $html, Collection $steps): string
    {
        $items = '';

        foreach ($steps as $step) {
            $items .= '<li><h3>'.BilingualMarkup::pair($step->title_id, $step->title_ja).'</h3><p>'.BilingualMarkup::pair($step->body_id, $step->body_ja).'</p></li>';
        }

        $columns = max(1, min(5, $steps->count()));
        $style = '<style>@media(min-width:801px){ol.steps{grid-template-columns:repeat('.$columns.',1fr)}}</style>';
        $html = str_replace('</head>', $style.'</head>', $html);

        return (string) preg_replace('/<ol class="steps">.*?<\/ol>/s', '<ol class="steps">'.$items.'</ol>', $html, 1);
    }

    private static function card(Program $program): string
    {
        $image = $program->image_url
            ? '<div class="ph"><img src="'.e($program->image_url).'" alt="'.e($program->image_alt).'" loading="lazy" onerror="this.remove()"></div>'
            : '';

        return '<article class="card">'.$image
            .'<div class="bx"><h3><a href="#'.e($program->dialogId()).'">'.BilingualMarkup::pair($program->title_id, $program->title_ja).'</a></h3>'
            .'<p>'.BilingualMarkup::pair($program->excerpt_id, $program->excerpt_ja).'</p>'
            .'<p class="m">'.BilingualMarkup::pair($program->note_id, $program->note_ja).'</p>'
            .'<span class="more" aria-hidden="true">'.BilingualMarkup::pair('Lihat detail', '詳しく見る').'</span></div></article>';
    }

    private static function dialog(Program $program): string
    {
        $id = e($program->dialogId());
        $image = $program->image_url
            ? '<img src="'.e($program->image_url).'" alt="" loading="lazy" onerror="this.remove()">'
            : '';

        return '<dialog class="dlg" id="'.$id.'" aria-labelledby="'.$id.'-t">'
            .'<div class="bar"><button class="x" type="button" data-close aria-label="Tutup / 閉じる"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M5 5 19 19M19 5 5 19" stroke="currentColor" stroke-width="2.5"/></svg></button></div>'
            .'<div class="in">'
            .'<h2 class="slant" id="'.$id.'-t">'.BilingualMarkup::pair($program->title_id, $program->title_ja).'</h2>'
            .$image
            .'<div class="txt">'.BilingualMarkup::html($program->body_id, $program->body_ja).'</div>'
            .'<div class="acts"><a class="btn" href="https://wa.me/6285266668894" target="_blank" rel="noopener">'.BilingualMarkup::pair('Tanya lewat WhatsApp', 'WhatsAppで相談する').'</a></div>'
            .'</div></dialog>';
    }

    /**
     * @param  Collection<int, Gallery>  $galleries
     */
    public static function galleries(string $html, Collection $galleries): string
    {
        $tiles = '';

        foreach ($galleries as $gallery) {
            $photos = $gallery->photos;
            $cover = $photos->firstWhere('is_cover', true) ?? $photos->first();

            if (! $cover) {
                continue;
            }

            $sources = $photos->sortBy(fn ($photo) => $photo->is_cover ? -1 : $photo->sort)->pluck('url')->values();
            $json = e(json_encode($sources, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            $tiles .= '<button type="button" class="g" data-photos="'.$json.'"><img src="'.e($cover->url).'" alt="" loading="lazy" onerror="this.parentNode.remove()"><span class="cap">'.BilingualMarkup::pair($gallery->title_id, $gallery->title_ja).'</span></button>';
        }

        $html = BilingualMarkup::replaceDiv($html, '<div class="gal">', '<div class="gal">'.$tiles.'</div>');

        $script = '<script>(function(){var buttons=[].slice.call(document.querySelectorAll(".g[data-photos]"));if(!buttons.length||typeof show!=="function")return;var flat=[];buttons.forEach(function(b){var photos=[];try{photos=JSON.parse(b.getAttribute("data-photos"))}catch(e){}if(!photos.length){var img=b.querySelector("img");if(img)photos=[img.src]}var cap=b.querySelector(".cap")?b.querySelector(".cap").innerHTML:"";var start=flat.length;photos.forEach(function(src){flat.push({src:src,cap:cap})});b.onclick=function(){show(start);document.getElementById("lb").showModal()}});if(!flat.length)return;window.show=function(i){n=(i+flat.length)%flat.length;im.src=flat[n].src;fc.innerHTML=flat[n].cap}})();</script>';

        return str_replace('</body>', $script.'</body>', $html);
    }

    /**
     * @param  Collection<int, HeroSlide>  $slides
     */
    public static function slides(string $html, Collection $slides): string
    {
        if ($slides->isEmpty()) {
            return $html;
        }

        $first = $slides->first();
        $copy = '<div class="copy"><h1 class="slant">'.self::heroTitle($first->title_id, $first->title_ja).'</h1>'
            .'<p class="lead">'.BilingualMarkup::pair($first->description_id, $first->description_ja).'</p>'
            .'<div class="acts">'.self::heroButton($first).'</div></div>';

        $html = BilingualMarkup::replaceDiv($html, '<div class="copy">', $copy);

        $slideData = $slides->map(fn (HeroSlide $slide) => [
            $slide->image_url,
            $slide->focus_x,
            $slide->focus_y,
        ])->values();
        $copies = $slides->map(fn (HeroSlide $slide) => [
            'title' => self::heroTitle($slide->title_id, $slide->title_ja),
            'lead' => BilingualMarkup::pair($slide->description_id, $slide->description_ja),
            'button' => self::heroButton($slide),
        ])->values();

        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
        $slidesJson = json_encode($slideData, $flags);
        $copiesJson = json_encode($copies, $flags);

        $slidesAt = strpos($html, 'var SLIDES=');
        $slidesEnd = $slidesAt === false ? false : strpos($html, ';/* lama tiap foto', $slidesAt);

        if ($slidesAt !== false && $slidesEnd !== false) {
            $html = substr($html, 0, $slidesAt).'var SLIDES='.$slidesJson.substr($html, $slidesEnd);
        }
        $script = 'var SLIDE_COPY='.$copiesJson.';function updateHeroCopy(k){var c=SLIDE_COPY[k];if(!c)return;var h=document.querySelector(".hero h1"),p=document.querySelector(".hero .lead"),a=document.querySelector(".hero .acts");if(!a){a=document.createElement("div");a.className="acts";var copy=document.querySelector(".hero .copy");if(copy)copy.appendChild(a)}if(h)h.innerHTML=c.title;if(p)p.innerHTML=c.lead;if(a){a.innerHTML=c.button;a.style.display=c.button?"flex":"none"}}';
        $html = str_replace('var SLIDE_MS=4500;', 'var SLIDE_MS=4500;'.$script, $html);
        $html = str_replace(
            'var EDGE=[[5,4,4,4,5,6],[3,4,4,4,3,2],[5,4,3,4,5,6],[4,4,4,4,3,2]],TOP=[[1,0,0,0,1],[1,1,1,0,0],[0,0,1,1,1],[1,0,1,0,1]];',
            'var EDGE_BASE=[[5,4,4,4,5,6],[3,4,4,4,3,2],[5,4,3,4,5,6],[4,4,4,4,3,2]],TOP_BASE=[[1,0,0,0,1],[1,1,1,0,0],[0,0,1,1,1],[1,0,1,0,1]];var EDGE=SLIDES.map(function(_,i){return EDGE_BASE[i%EDGE_BASE.length]}),TOP=SLIDES.map(function(_,i){return TOP_BASE[i%TOP_BASE.length]});',
            $html,
        );
        $html = str_replace('function go(k){next=k;dots();', 'function go(k){next=k;dots();updateHeroCopy(k);', $html);
        $html = str_replace('function start(k){cur=next=k;dots();', 'function start(k){cur=next=k;dots();updateHeroCopy(k);', $html);

        return $html;
    }

    /**
     * @param  Collection<int, PartnerCampus>  $campuses
     */
    public static function partners(string $html, Collection $campuses): string
    {
        $items = '';

        foreach ($campuses as $campus) {
            $items .= '<li>'.BilingualMarkup::pair($campus->name_id, $campus->name_ja).'<small>'.BilingualMarkup::pair($campus->city_id, $campus->city_ja).'</small></li>';
        }

        $start = strpos($html, '<ul class="uni">');
        $end = $start === false ? false : strpos($html, '</ul>', $start);

        if ($start === false || $end === false) {
            return $html;
        }

        return substr($html, 0, $start).'<ul class="uni">'.$items.'</ul>'.substr($html, $end + 5);
    }

    /**
     * @param  Collection<int, FooterLink>  $links
     */
    public static function contact(string $html, ?ContactSetting $contact, Collection $links): string
    {
        if (! $contact) {
            return $html;
        }

        $heading = BilingualMarkup::pair($contact->heading_id, $contact->heading_ja);
        $intro = BilingualMarkup::pair($contact->intro_id, $contact->intro_ja);
        $hours = BilingualMarkup::pair($contact->hours_id, $contact->hours_ja);
        $phone = filled($contact->phone_label)
            ? '<a class="tel slant" href="'.e($contact->phone_href ?: '#').'">'.e($contact->phone_label).'</a>'
            : '';
        $buttons = '';

        if ($contact->showsWhatsapp()) {
            $buttons .= '<a class="btn wh" href="'.e($contact->whatsapp_url).'">'.BilingualMarkup::pair($contact->whatsapp_label_id, $contact->whatsapp_label_ja ?: $contact->whatsapp_label_id).'</a>';
        }

        if ($contact->showsEmail()) {
            $buttons .= '<a class="btn alt" href="'.e($contact->mailto()).'">'.BilingualMarkup::pair($contact->email_label_id, $contact->email_label_ja ?: $contact->email_label_id).'</a>';
        }

        $acts = $buttons !== '' ? '<div class="acts">'.$buttons.'</div>' : '';
        $sub = '<span class="sub"><span class="t" lang="id"><span lang="ja">'.e((string) $contact->heading_ja).'</span></span><span class="t" lang="ja"><span lang="id">'.e((string) $contact->heading_id).'</span></span></span>';
        $section = '<section class="cta" id="kontak"><div class="wrap"><h2 class="h w"><span class="big">'.$heading.'</span>'.$sub.'</h2><p>'.$intro.'</p>'.$phone.'<p>'.$hours.'</p>'.$acts.'</div></section>';

        $start = strpos($html, '<section class="cta" id="kontak">');
        $end = $start === false ? false : strpos($html, '</section>', $start);

        if ($start !== false && $end !== false) {
            $html = substr($html, 0, $start).$section.substr($html, $end + strlen('</section>'));
        }

        $footerAt = strpos($html, '<footer class="ft">');
        $footerEnd = $footerAt === false ? false : strpos($html, '</footer>', $footerAt);

        if ($footerAt === false || $footerEnd === false) {
            return $html;
        }

        $address = '<address><b>'.e((string) $contact->organization).'</b><br>'.BilingualMarkup::pair($contact->address_id, $contact->address_ja);
        if (filled($contact->email)) {
            $address .= '<br><a href="'.e($contact->mailto()).'">'.e($contact->email).'</a>';
        }
        $address .= '</address>';

        $items = '';
        foreach ($links as $link) {
            $items .= '<li><a href="'.e($link->url).'">'.BilingualMarkup::pair($link->label_id, $link->label_ja).'</a></li>';
        }

        $footer = substr($html, $footerAt, $footerEnd - $footerAt);
        $footer = (string) preg_replace('/<address>.*?<\/address>/s', $address, $footer, 1);
        $footer = (string) preg_replace('/<ul>.*?<\/ul>/s', '<ul>'.$items.'</ul>', $footer, 1);
        $footer = (string) preg_replace('/<small>.*?<\/small>/s', '<small>'.e((string) $contact->copyright).'</small>', $footer, 1);

        return substr($html, 0, $footerAt).$footer.substr($html, $footerEnd);
    }

    private static function heroButton(HeroSlide $slide): string
    {
        if (! $slide->hasButton()) {
            return '';
        }

        return '<a class="btn" href="'.e($slide->button_url).'">'.BilingualMarkup::pair($slide->button_label_id, $slide->button_label_ja ?: $slide->button_label_id).'</a>';
    }

    private static function heroTitle(string $indonesian, ?string $japanese): string
    {
        return '<span class="t" lang="id">'.self::heroLines($indonesian).'</span><span class="t" lang="ja">'.self::heroLines($japanese ?: $indonesian).'</span>';
    }

    private static function heroLines(string $text): string
    {
        $lines = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n/", $text) ?: []), fn (string $line) => $line !== ''));

        if (count($lines) < 2) {
            return e($text);
        }

        return implode('', array_map(fn (string $line) => '<span class="nb">'.e($line).'</span>', $lines));
    }
}
