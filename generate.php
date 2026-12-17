<?php
declare(strict_types=1);

$supported_languages = ['en', 'fr'];
$supported_languages_names = ['en' => 'English', 'fr' => 'Français'];

$app_supported_languages = [
    "Azərbaycan",
    "Bosanski",
    "Català",
    "Dansk",
    "Deutsch",
    "Eesti",
    "English",
    "Español",
    "Esperanto",
    "Euskara",
    "Français",
    "Gaeilge",
    "Galego",
    "Hrvatski",
    "Indonesia",
    "Indonesia",
    "Italiano",
    "Latviešu",
    "Lietuvių",
    "Magyar",
    "Nederlands",
    "Norsk bokmål (Norge)",
    "Polski",
    "Português",
    "Português (Brasil)",
    "Română",
    "Slovenčina",
    "Slovenščina (Slovenija)",
    "Suomi",
    "Svenska",
    "Taqbaylit",
    "Tiếng Việt",
    "Türkçe",
    "Čeština",
    "Ελληνικά",
    "Беларуская",
    "Български",
    "Македонски",
    "Русский",
    "Српски",
    "Українська",
    "עברית",
    "اردو",
    "العربية",
    "فارسی",
    "मराठी",
    "हिन्दी",
    "বাংলা",
    "தமிழ்",
    "ಕನ್ನಡ",
    "ไทย",
    "中文 (中国)",
    "中文 (台灣)",
    "中文 (香港)",
    "日本語",
    "한국어"
];

$app_supported_languages_html = implode("\n", array_map(fn($value): string => '<li>'.$value.'</li>', $app_supported_languages));

$content = '';
$template_content = '
    <div id="lang_{lang}_box" class="{classes}" lang="{lang}">
        <p>{description}</p>

        <div class="gallery">
            {gallery}
        </div>

        <hr />

        <h2 class="subtitle">{installation.title}</h2>

        <p>{installation.instruction}</p>

        <p class="is-centered">
            <a class="button is-primary" href="https://github.com/breezy-weather/breezy-weather/releases/download/v6.2.3/breezy-weather-v6.2.3_standard.apk">
                {installation.download}
            </a>
            <a class="button is-info is-outlined" href="https://github.com/breezy-weather/breezy-weather/blob/main/INSTALL.md">
                {installation.other_methods}
            </a>
        </p>

        <article class="message is-info">
            <div class="message-header">
                <p>{installation.note.title}</p>
            </div>
            <div class="message-body">{installation.note.content}</div>
        </article>

        <hr />

        <h2 class="subtitle">{updates.title}</h2>

        <p>{updates.instruction}</p>

        <hr />

        <h2 class="subtitle">{questions.title}</h2>

        <h3 class="is-size-5">{questions.platform}</h3>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.supported_os.title}</summary>

            <p class="mt-4">{questions.supported_os.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.supported_languages.title}</summary>

            <p class="mt-4">{questions.supported_languages.content}</p>
            <ul>
                {app_supported_languages_html}
            </ul>
        </details>

        <h3 class="is-size-5">{questions.privacy}</h3>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.free.title}</summary>

            <p class="mt-4">{questions.free.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.collect.title}</summary>

            <p class="mt-4">{questions.collect.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.location_sharing.title}</summary>

            <p class="mt-4">{questions.location_sharing.content}</p>
        </details>

        <h3 class="is-size-5">{questions.weather_data}</h3>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.accurate.title}</summary>

            <p class="mt-4">{questions.accurate.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.api_key.title}</summary>

            <p class="mt-4">{questions.api_key.content}</p>
        </details>

        <h3 class="is-size-5">{questions.features}</h3>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.aqi.title}</summary>

            <p class="mt-4">{questions.aqi.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.alert.title}</summary>

            <p class="mt-4">{questions.alert.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.radar.title}</summary>

            <p class="mt-4">{questions.radar.content}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.historical.title}</summary>

            <p class="mt-4">{questions.historical.content}</p>
        </details>

        <h3 class="is-size-5">{questions.widgets}</h3>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.widgets.title}</summary>

            <p class="mt-4">{questions.widgets.content1}</p>

            <p>{questions.widgets.content2}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.notifications.title}</summary>

            <p class="mt-4">{questions.notifications.content1}</p>

            <p>{questions.notifications.content2}</p>
        </details>

        <details class="box">
            <summary class="has-text-weight-bold is-size-6">{questions.watch.title}</summary>

            <p class="mt-4">{questions.watch.content1}</p>

            <p><a href="https://github.com/breezy-weather/breezy-weather/blob/main/3RD_PARTY.md">{questions.watch.content2}</a>.</p>

            <p>{questions.watch.content3}</p>
        </details>

        <hr />

        <h2 class="subtitle">{documentation.title}</h2>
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
        '{description}' => $json['description'],
        '{gallery}' => $gallery,

        '{installation.title}' => $json['installation.title'],
        '{installation.instruction}' => $json['installation.instruction'],
        '{installation.download}' => $json['installation.download'],
        '{installation.other_methods}' => $json['installation.other_methods'],
        '{installation.note.title}' => $json['installation.note.title'],
        '{installation.note.content}' => $json['installation.note.content'],

        '{updates.title}' => $json['updates.title'],
        '{updates.instruction}' => $json['updates.instruction'],

        '{questions.title}' => $json['questions.title'],

        '{questions.platform}' => $json['questions.platform'],
        '{questions.supported_languages.title}' => $json['questions.supported_languages.title'],
        '{questions.supported_languages.content}' => $json['questions.supported_languages.content'],
        '{app_supported_languages_html}' => $app_supported_languages_html,
        '{questions.supported_os.title}' => $json['questions.supported_os.title'],
        '{questions.supported_os.content}' => $json['questions.supported_os.content'],

        '{questions.privacy}' => $json['questions.privacy'],
        '{questions.free.title}' => $json['questions.free.title'],
        '{questions.free.content}' => $json['questions.free.content'],
        '{questions.collect.title}' => $json['questions.collect.title'],
        '{questions.collect.content}' => $json['questions.collect.content'],
        '{questions.location_sharing.title}' => $json['questions.location_sharing.title'],
        '{questions.location_sharing.content}' => $json['questions.location_sharing.content'],

        '{questions.weather_data}' => $json['questions.weather_data'],
        '{questions.accurate.title}' => $json['questions.accurate.title'],
        '{questions.accurate.content}' => $json['questions.accurate.content'],
        '{questions.api_key.title}' => $json['questions.api_key.title'],
        '{questions.api_key.content}' => $json['questions.api_key.content'],

        '{questions.features}' => $json['questions.features'],
        '{questions.aqi.title}' => $json['questions.aqi.title'],
        '{questions.aqi.content}' => $json['questions.aqi.content'],
        '{questions.alert.title}' => $json['questions.alert.title'],
        '{questions.alert.content}' => $json['questions.alert.content'],
        '{questions.radar.title}' => $json['questions.radar.title'],
        '{questions.radar.content}' => $json['questions.radar.content'],
        '{questions.historical.title}' => $json['questions.historical.title'],
        '{questions.historical.content}' => $json['questions.historical.content'],

        '{questions.widgets}' => $json['questions.widgets'],
        '{questions.widgets.title}' => $json['questions.widgets.title'],
        '{questions.widgets.content1}' => $json['questions.widgets.content1'],
        '{questions.widgets.content2}' => $json['questions.widgets.content2'],
        '{questions.notifications.title}' => $json['questions.notifications.title'],
        '{questions.notifications.content1}' => $json['questions.notifications.content1'],
        '{questions.notifications.content2}' => $json['questions.notifications.content2'],
        '{questions.watch.title}' => $json['questions.watch.title'],
        '{questions.watch.content1}' => $json['questions.watch.content1'],
        '{questions.watch.content2}' => $json['questions.watch.content2'],
        '{questions.watch.content3}' => $json['questions.watch.content3'],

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
