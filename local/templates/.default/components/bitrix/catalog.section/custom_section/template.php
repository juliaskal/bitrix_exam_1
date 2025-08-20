		<!-- Portfolio List Section -->
		<section class="portfolio section">

			<div class="container">
				<div class="row gy-4">

				<? foreach ($arResult['ITEMS'] as $item): ?>

					<div class="col-lg-4">
						<article>
							<div class="post-img">
								<img src='<?=$item['DETAIL_PICTURE']['SRC']?>' alt="" class="img-fluid" width="<?= $arResult["DETAIL_PICTURE"]["WIDTH"]?>" height="<?= $arResult["DETAIL_PICTURE"]["HEIGHT"]?>">
							</div>
							<div class="card-body">
								<h5 class="title"><a href="<?= $item['DETAIL_PAGE_URL']?>"><?= $item['NAME']?></a></h5>
								<p class="card-text"><?= $item['PREVIEW_TEXT'] ?></p>
							</div>
						</article>
					</div><!-- End list item -->

				<? endforeach  ?>

				</div>

			</div><!-- End Portfolio Container -->

		</section><!-- /Portfolio List Section -->
