<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Localization\Loc;

require_once $_SERVER['DOCUMENT_ROOT'] . '/local/templates/.default/include/boot.php';

Asset::getInstance()->addCss("/local/templates/exam1_type2/assets/vendor/bootstrap/css/bootstrap.min.css");
Asset::getInstance()->addCss("/local/templates/exam1_type2/assets/vendor/bootstrap-icons/bootstrap-icons.css");
Asset::getInstance()->addCss("/local/templates/exam1_type2/assets/css/style.css");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?=$APPLICATION->ShowTitle();?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <?$APPLICATION->ShowHead();?>

  <!-- Favicons -->
  <link href="<?=STATISTIC_TEMPLATE_PATH?>/assets/img/favicon.png" rel="icon">

</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div>
      <?$APPLICATION->ShowPanel();?>
    </div>

    <div class="d-flex align-items-center justify-content-between">
      <a href="/statistic/dashboard/" class="logo d-flex align-items-center">
        <img src="<?=STATISTIC_TEMPLATE_PATH?>/assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Статистика</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <?$APPLICATION->IncludeComponent(
      "bitrix:system.auth.form",
      "custom_auth",
      Array(
        "FORGOT_PASSWORD_URL" => "",
        "PROFILE_URL" => "/statistic_na/profile/",
        "REGISTER_URL" => "",
        "SHOW_ERRORS" => "N"
      )
    );?>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
    <?$APPLICATION->IncludeComponent(
      "bitrix:menu",
      "custom_statistic",
      Array(
        "ALLOW_MULTI_SELECT" => "Y",
        "CHILD_MENU_TYPE" => "st_second",
        "DELAY" => "N",
        "MAX_LEVEL" => "2",
        "MENU_CACHE_GET_VARS" => array(""),
        "MENU_CACHE_TIME" => "3600",
        "MENU_CACHE_TYPE" => "Y",
        "MENU_CACHE_USE_GROUPS" => "Y",
        "ROOT_MENU_TYPE" => "st_first",
        "USE_EXT" => "Y"
      )
    );?>
    </ul>
  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle mb-4">
      <h1><?=$APPLICATION->ShowTitle();?></h1>
    </div><!-- End Page Title -->

    <section class="section <?=$APPLICATION->showProperty("page_css_class");?>">