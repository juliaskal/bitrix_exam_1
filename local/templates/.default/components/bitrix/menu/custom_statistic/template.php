<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$previousLevel = 0;
foreach($arResult as $arItem):
?>
	<?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
		<?=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
	<?endif?>

	<?if ($arItem["IS_PARENT"] && $arItem["SELECTED"]):?>
        <li class="nav-item">
        <a class="nav-link" data-bs-target="#<?=$arItem["TEXT"]?>-nav" href="<?=$arItem["LINK"]?>">
          <i class="bi <?=$arItem['PARAMS']['menu_ico']?>"></i><span><?=$arItem["TEXT"]?></span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="<?=$arItem["TEXT"]?>-nav" class="nav-content" data-bs-parent="#sidebar-nav">

    <? elseif ($arItem["IS_PARENT"]): ?>
        <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#<?=$arItem["TEXT"]?>-nav" data-bs-toggle="collapse" href="<?=$arItem["LINK"]?>">
          <i class="bi <?=$arItem['PARAMS']['menu_ico']?>"></i><span><?=$arItem["TEXT"]?></span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="<?=$arItem["TEXT"]?>-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">

	<?elseif ($arItem["DEPTH_LEVEL"] == 1):?>
        <li class="nav-item">
        <a class="nav-link <?= $arItem['SELECTED'] ? '' : 'collapsed' ?>" href="<?=$arItem["LINK"]?>">
          <i class="bi <?=$arItem['PARAMS']['menu_ico']?>"></i>
          <span><?=$arItem["TEXT"]?></span>
        </a>
      </li>
    <? elseif ($arItem['SELECTED']): ?>
        <li>
            <a href="<?=$arItem["LINK"]?>" class="active">
              <i class="bi bi-circle"></i><span><?=$arItem["TEXT"]?></span>
            </a>
          </li>
    <? else: ?>
        <li>
            <a href="<?=$arItem["LINK"]?>">
              <i class="bi bi-circle"></i><span><?=$arItem["TEXT"]?></span>
            </a>
          </li>
	<?endif?>

	<?$previousLevel = $arItem["DEPTH_LEVEL"];?>

<?endforeach?>

<?if ($previousLevel > 1)://close last item tags?>
	<?=str_repeat("</ul></li>", ($previousLevel-1) );?>
<?endif?>
