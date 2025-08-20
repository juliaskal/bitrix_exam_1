<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Статистика");
?>

<?php LocalRedirect('/statistic_na/dashboard/', false, '302 Found');?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>