<?php B_PROLOG_INCLUDED === true || die();

foreach ($arResult["ITEMS"] as $i => $item)
{
	if ($item["DETAIL_PICTURE"])
	{
		$img = CFile::resizeImageGet(
			$item["DETAIL_PICTURE"],
			[
				"width" => $arParams["RESIZE_IMG_WIDTH"],
				"height" => $arParams["RESIZE_IMG_HEIGHT"],
			],
			BX_RESIZE_IMAGE_EXACT,
			true
		);

		$arResult["ITEMS"][$i]["DETAIL_PICTURE"]["WIDTH"] = $img["width"];
		$arResult["ITEMS"][$i]["DETAIL_PICTURE"]["HEIGHT"] = $img["height"];
		$arResult["ITEMS"][$i]["DETAIL_PICTURE"]["SRC"] = $img["src"];
	}
}
