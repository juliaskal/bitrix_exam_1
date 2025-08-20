<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

		<div class="footer-search">
			<div class="container">
				<div class="row justify-content-center text-center">
					<div class="col-lg-6">
						<h4>
                            <?= \Bitrix\Main\Localization\Loc::getMessage("SEARCH"); ?>
                        </h4>
						<form action="<?=$arResult['FORM_ACTION']?>" method="post">
							<div class="search-form">
								<input class="input-seach" type="text" name="q">
								<input class="button-seach" name="s" type="submit" value="<?= \Bitrix\Main\Localization\Loc::getMessage("FIND"); ?>">
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
