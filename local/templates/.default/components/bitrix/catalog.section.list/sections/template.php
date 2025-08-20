<section class="portfolio-sections section">
	<div class="container">
		<div class="row gy-4">

			<? foreach ($arResult['SECTIONS'] as $arSection):?>

				<div class="col-lg-6">
					<div class="service-item position-relative">
						<div class="img">
							<img src="<?=$arSection['PICTURE']['SRC']?>" class="img-fluid" alt="">
						</div>
						<div class="details">
							<a href="<?=$arSection['SECTION_PAGE_URL']?>">
								<?= $arSection['NAME']?>
							</a>
							<p><?= $arSection['DESCRIPTION']?>
							</p>
						</div>
					</div>
				</div>

			<? endforeach ?>

		</div>
	</div>
</section>
