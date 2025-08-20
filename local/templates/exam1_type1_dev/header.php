<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/local/templates/.default/include/header.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/local/templates/.default/include/boot.php";

use Bitrix\Main\Application;

$isMainPage = Application::getInstance()->getContext()->getRequest()->getRequestedPageDirectory() == "/";

?>

	<?php if (!$isMainPage): ?>
		<!-- Page Title -->
		<div class="page-title dark-background">
			<div class="container position-relative">
				<h1><?=$APPLICATION->showTitle();?></h1>
				 	<?php $APPLICATION->ShowProperty("page_text_under_title");?>
					<nav class="breadcrumbs">
						<ol>
							<?$APPLICATION->IncludeComponent(
								"bitrix:breadcrumb",
								"dev_breadcrumb",
								Array(
									"PATH" => "",
									"SITE_ID" => "s1",
									"START_FROM" => "0"
								)
							);?>
						</ol>
					</nav>
			</div>
		</div><!-- End Page Title -->
	<?php endif; ?>
