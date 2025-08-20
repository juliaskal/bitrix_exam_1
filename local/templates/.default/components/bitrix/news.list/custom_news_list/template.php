<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">

              <div class="d-flex py-4 px-4">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>№</th>
                      <th><?=getMessage("PRODUCT");?></th>
                      <th><?=getMessage("PRODUCT_CATEGORY");?></th>
                      <th><?=getMessage("CITY");?></th>
                      <th><?=getMessage("QUANTITY");?></th>
                    </tr>
                  </thead>
                  <tbody>
					<?foreach($arResult["ITEMS"] as $arItem):?>
                    <tr>
                      <td><?= $arItem["NAME"]?></td>
                      <td><a href="<?= $arItem["DETAIL_PAGE_URL"]?>"><?= $arItem["PROPERTIES"]["PRODUCT"]["VALUE"]?></a></td>
                      <td><?= $arItem["PROPERTIES"]["PRODUCT_CATEGORY"]["VALUE"]?></td>
                      <td><?= $arItem["PROPERTIES"]["CITY"]["VALUE"]?></td>
                      <td><?= $arItem["PROPERTIES"]["QUANTITY"]["VALUE"]?></td>
                  	</tr>
					<?endforeach;?>
                  </tbody>
                </table>
              </div>

              <div class="d-flex py-2 px-4 flex-column">
                  <?=$arResult["NAV_STRING"]?>
              </div>

            </div>
          </div>

        </div>
      </div>