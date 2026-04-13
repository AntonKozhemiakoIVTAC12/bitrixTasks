<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
?>

<div class="article-list">
    <?php if (!empty($arResult["ITEMS"])): ?>
        <?php $i = 0; ?>
        <?php foreach ($arResult["ITEMS"] as $item): ?>
            <?php
            $i++;

            $this->AddEditAction(
                    $item["ID"],
                    $item["EDIT_LINK"],
                    CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT")
            );
            $this->AddDeleteAction(
                    $item["ID"],
                    $item["DELETE_LINK"],
                    CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"),
                    ["CONFIRM" => GetMessage("CT_BNL_ELEMENT_DELETE_CONFIRM")]
            );

            $detailUrl = !empty($item["DETAIL_PAGE_URL"]) ? $item["DETAIL_PAGE_URL"] : "#";
            $title = $item["NAME"] ?? "";
            $text = $item["PREVIEW_TEXT"] ?? "";

            $bgIndex = (($i - 1) % 6) + 1;
            $bgImage = "/images/article-item-bg-" . $bgIndex . ".jpg";
            ?>
            <a
                    class="article-item article-list__item"
                    href="<?=htmlspecialcharsbx($detailUrl)?>"
                    id="<?=$this->GetEditAreaId($item["ID"]);?>"
                    data-anim="anim-3"
            >
                <div class="article-item__background">
                    <img class="loaded" src="<?=htmlspecialcharsbx($bgImage)?>" alt="<?=htmlspecialcharsbx($title)?>">
                </div>

                <div class="article-item__wrapper">
                    <div class="article-item__title"><?=htmlspecialcharsbx($title)?></div>
                    <?php if ($text): ?>
                        <div class="article-item__content"><?=$text?></div>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="article-item article-list__item">
            <div class="article-item__wrapper">
                <div class="article-item__title">Новостей пока нет</div>
            </div>
        </div>
    <?php endif; ?>
</div>