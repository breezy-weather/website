<?php
declare(strict_types=1);

$supported_languages = ['en', 'fr'];
$supported_languages_names = ['en' => 'English', 'fr' => 'Français'];

$content = '';
$template_content = '
    <div id="lang_{lang}_box" class="{classes}" lang="{lang}">
        <h2 class="subtitle">{short_description}</h2>

        <p>{description}</p>

        <div class="gallery">
            {gallery}
        </div>

        <hr />

        <h3 class="subtitle">{installation.title}</h3>

        <p>{installation.instruction1}</p>

        <p class="is-centered">
            <a class="button is-primary" href="https://github.com/breezy-weather/breezy-weather/releases/download/v6.2.3/breezy-weather-v6.2.3_standard.apk">
                {installation.download}
            </a>
        </p>

        <p>{installation.instruction2}</p>

        <p>{installation.instruction3}</p>

        <hr />

        <p>{documentation.title}</p>
        <ul>
            <li>{documentation.help}</li>
        </ul>
        <ul>
            <li>{documentation.homepage}</li>
            <li>{documentation.day_details}</li>
            <li>{documentation.settings}</li>
        </ul>
        <ul>
            <li>{documentation.sources}</li>
            <li>{documentation.coverage}</li>
        </ul>
        <ul>
            <li>{documentation.third_party}</li>
        </ul>
        <ul>
            <li>{documentation.privacy_policy}</li>
        </ul>
    </div>
';

$tabs = '';
foreach ($supported_languages as $lang) {
    $tabs .= '<li id="lang_'.$lang.'" lang="'.$lang.'"'.(($lang === 'en') ? ' class="is-active"' : '').'><a>'.$supported_languages_names[$lang].'</a></li>';
}

foreach ($supported_languages as $lang) {
    $json = json_decode(file_get_contents('translations/'.$lang.'.json'), true);

    $gallery = '';
    foreach ($json['images'] as $img) {
        $gallery .= '<img src="'.$img.'" alt="" />';
        $gallery .= "\n";
    }

    $content .= strtr($template_content, [
        '{lang}' => $lang,
        '{classes}' => 'content' . (($lang != "en") ? ' is-hidden' : ''),
        '{short_description}' => $json['short_description'],
        '{description}' => $json['description'],
        '{gallery}' => $gallery,
        '{installation.title}' => $json['installation.title'],
        '{installation.instruction1}' => $json['installation.instruction1'],
        '{installation.download}' => $json['installation.download'],
        '{installation.instruction2}' => $json['installation.instruction2'],
        '{installation.instruction3}' => $json['installation.instruction3'],
        '{documentation.title}' => $json['documentation.title'],
        '{documentation.help}' => $json['documentation.help'],
        '{documentation.homepage}' => $json['documentation.homepage'],
        '{documentation.day_details}' => $json['documentation.day_details'],
        '{documentation.settings}' => $json['documentation.settings'],
        '{documentation.sources}' => $json['documentation.sources'],
        '{documentation.coverage}' => $json['documentation.coverage'],
        '{documentation.third_party}' => $json['documentation.third_party'],
        '{documentation.privacy_policy}' => $json['documentation.privacy_policy']
    ]);
}

$template = file_get_contents('template.html');

file_put_contents(
    'public/index.html',
    strtr($template, [
        '{tabs}' => $tabs,
        '{content}' => $content
    ])
);

/* EOF */
