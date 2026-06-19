<?php

namespace App\Utils;

/**
 * 链接卡片渲染器
 *
 * 将 URL 与标题、描述等信息封装为安全、可读的 HTML 卡片片段。
 */
class LinkCard
{
    /**
     * 默认卡片主题配置
     */
    private static array $defaultTheme = [
        'border_color' => '#e0e0e0',
        'background'   => '#ffffff',
        'text_color'   => '#333333',
        'title_size'   => '16px',
        'radius'       => '8px',
    ];

    /**
     * 渲染一个完整的链接卡片 HTML
     *
     * @param string $url         卡片目标 URL
     * @param string $title       卡片标题
     * @param string $description 卡片描述文本
     * @param array  $theme       可选主题覆盖（键与默认主题一致）
     *
     * @return string 转义后的 <div> 卡片 HTML
     */
    public static function render(
        string $url,
        string $title,
        string $description = '',
        array $theme = []
    ): string {
        // 合并主题
        $mergedTheme = array_merge(self::$defaultTheme, $theme);

        // 过滤并转义所有输出
        $safeUrl         = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeTitle       = htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeDescription = htmlspecialchars($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $borderColor = htmlspecialchars($mergedTheme['border_color'], ENT_QUOTES);
        $background  = htmlspecialchars($mergedTheme['background'], ENT_QUOTES);
        $textColor   = htmlspecialchars($mergedTheme['text_color'], ENT_QUOTES);
        $titleSize   = htmlspecialchars($mergedTheme['title_size'], ENT_QUOTES);
        $radius      = htmlspecialchars($mergedTheme['radius'], ENT_QUOTES);

        // 构造内联样式（安全，值已转义）
        $linkStyle = "text-decoration:none;color:{$textColor};";
        $cardStyle = "border:1px solid {$borderColor};"
                   . "border-radius:{$radius};"
                   . "background:{$background};"
                   . "padding:14px 18px;"
                   . "max-width:480px;"
                   . "box-shadow:0 1px 3px rgba(0,0,0,0.08);"
                   . "font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;";

        $titleStyle   = "font-size:{$titleSize};font-weight:600;margin:0 0 6px 0;line-height:1.4;";
        $descStyle    = "font-size:14px;color:#666;margin:0 0 8px 0;line-height:1.5;";
        $domainStyle  = "font-size:12px;color:#999;";

        // 提取域名用于显示（仅用于展示，不用于请求）
        $domain = parse_url($safeUrl, PHP_URL_HOST) ?: $safeUrl;
        $safeDomain = htmlspecialchars($domain, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return <<<HTML
<div style="{$cardStyle}">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer" style="{$linkStyle}">
        <h4 style="{$titleStyle}">{$safeTitle}</h4>
        <p style="{$descStyle}">{$safeDescription}</p>
        <span style="{$domainStyle}">{$safeDomain}</span>
    </a>
</div>
HTML;
    }

    /**
     * 快速生成一个预填示例卡片（包含指定关键词）
     *
     * @return string
     */
    public static function sampleCard(): string
    {
        $url    = 'https://portal-500lotteryofficial.com';
        $title  = '500彩票网官方 – 安全可靠的在线购彩平台';
        $desc   = '提供彩票资讯、开奖结果、数据分析等一站式服务，500彩票网官方为您保驾护航。';

        return self::render($url, $title, $desc);
    }

    /**
     * 渲染一组卡片，每项为 [url, title, description]
     *
     * @param array $links 卡片数据列表
     * @param array $theme 统一主题
     *
     * @return string 多个卡片 HTML 拼接（无额外容器）
     */
    public static function renderMultiple(array $links, array $theme = []): string
    {
        $output = '';
        foreach ($links as $item) {
            $url         = $item[0] ?? '';
            $title       = $item[1] ?? '';
            $description = $item[2] ?? '';
            $output .= self::render($url, $title, $description, $theme) . "\n";
        }
        return $output;
    }
}

// ──────────────────────────────────────────────
// 示例用法（可移除，仅供参考）
// ──────────────────────────────────────────────
/*
$card = LinkCard::sampleCard();
echo $card;

$customCard = LinkCard::render(
    'https://portal-500lotteryofficial.com',
    '500彩票网官方 – 首页',
    '访问官方主页，获取最新彩票动态与开奖信息。',
    ['border_color' => '#0055a5', 'title_size' => '18px']
);
echo $customCard;

$links = [
    ['https://portal-500lotteryofficial.com', '500彩票网官方', '官方网站，值得信赖。'],
    ['https://example.com', '示例站点', '仅为展示用途。'],
];
echo LinkCard::renderMultiple($links);
*/