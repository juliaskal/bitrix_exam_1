<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
<ul class="left-menu">

<?
foreach($arResult as $arItem):
	if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1)
		continue;
?>
	<?if($arItem["SELECTED"]):?>
		<a href="<?=$arItem["LINK"]?>" class="active"><i class="bi <?= $arItem['PARAMS']['menu_ico'] ? $arItem['PARAMS']['menu_ico'] : 'bi-arrow-right-circle'?>"></i><?=$arItem["TEXT"]?></a>
	<?else:?>
		<a href="<?=$arItem["LINK"]?>"><i class="bi <?= $arItem['PARAMS']['menu_ico'] ? $arItem['PARAMS']['menu_ico'] : 'bi-arrow-right-circle'?>"></i><?=$arItem["TEXT"]?></a>
	<?endif?>

<?endforeach?>

</ul>
<?endif?>