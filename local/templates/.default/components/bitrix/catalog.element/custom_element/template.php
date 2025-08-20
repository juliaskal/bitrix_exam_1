
    <!-- Portfolio Details Section -->
    <section class="portfolio-details section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-8">
            <div class="portfolio-details-slider">
                  <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="" width="<?= $arResult["DETAIL_PICTURE"]["WIDTH"]?>" height="<?= $arResult["DETAIL_PICTURE"]["HEIGHT"]?>">
            </div>
          </div>

          <div class="col-lg-4">
            <div class="portfolio-info">
              <h3>
                <?= \Bitrix\Main\Localization\Loc::getMessage("PROJECT") ?>
              </h3>
              <ul>
                <li>
                  <strong>
                    <?=\Bitrix\Main\Localization\Loc::getMessage("SERVICES") ?>
                  </strong>: <?=$arResult["SECTION"]["NAME"]?>
                </li>
					      <li>
                  <strong>
                    <?=\Bitrix\Main\Localization\Loc::getMessage("DIRECTION") ?>
                  </strong>: <?=$arResult["PROPERTIES"]["BUSINESS_SECTOR"]["VALUE"]?>
                </li>
                <li>
                  <strong>
                    <?=\Bitrix\Main\Localization\Loc::getMessage("COMPANY") ?>
                  </strong>: <?=$arResult["PROPERTIES"]["CLIENT_NAME"]["VALUE"]?></li>
              </ul>
            </div>
            <div class="portfolio-description">
              <h2><?=$arResult["NAME"]?></h2>
              <p><?=$arResult["DETAIL_TEXT"]?></p>
            </div>
            <div>
              <a href="#"><b>В список</b></a>
            </div>

          </div>

        </div>

      </div>

    </section><!-- /Portfolio Details Section -->