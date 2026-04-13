<?php
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
define("BX_NO_ACCELERATOR_RESET", true);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

global $APPLICATION;
$APPLICATION->RestartBuffer();

header("Content-Type: text/html; charset=UTF-8");
?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Test news raw</title>

        <link rel="stylesheet" href="/local/templates/.default/components/bitrix/css/common.css?v=2">
        <link rel="stylesheet" href="/local/templates/.default/components/bitrix/news.list/my_news_list/style.css?v=2">
    </head>
    <body style="margin:0;padding:20px;background:#fff;">

    <?php
    $APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "my_news_list",
        array(
            "IBLOCK_TYPE" => "content",
            "IBLOCK_ID" => "1",
            "NEWS_COUNT" => "999",
            "DISPLAY_TOP_PAGER" => "N",
            "DISPLAY_BOTTOM_PAGER" => "N",
            "SORT_BY1" => "ACTIVE_FROM",
            "SORT_ORDER1" => "DESC",
            "FIELD_CODE" => array(
                0 => "NAME",
                1 => "PREVIEW_TEXT",
                2 => "PREVIEW_PICTURE",
                3 => "DETAIL_PICTURE",
                4 => "DATE_ACTIVE_FROM",
            ),
            "PROPERTY_CODE" => array(),
            "CACHE_TYPE" => "N",
            "CACHE_TIME" => "3600",
            "SET_TITLE" => "N",
            "DISPLAY_DATE" => "Y",
            "DISPLAY_NAME" => "Y",
            "DISPLAY_PICTURE" => "Y",
            "DISPLAY_PREVIEW_TEXT" => "Y",
        ),
        false
    );
    ?>

    </body>
    </html>
<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php"); ?>