<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Service/CatalogService.php';
function e(string|int|float|null $value): string { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
$catalog=new CatalogService(__DIR__.'/../data');
$rawCategory=trim((string)($_GET['category']??''));
$categoryId=$rawCategory!=='' && ctype_digit($rawCategory)?(int)$rawCategory:null;
$knownIds=array_map(static fn(Category $c):int=>$c->id(),$catalog->categories());
if($categoryId!==null && !in_array($categoryId,$knownIds,true)) $categoryId=null;
$products=$catalog->filterByCategory($categoryId); $activeCount=count($catalog->activeProducts()); $average=$catalog->averagePrice($products);
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Каталог товаров — TRPO 05</title><link rel="stylesheet" href="/assets/style.css"></head><body><div class="shell"><header class="top"><div><div class="eyebrow">Практическая работа № 5 · PHP ООП</div><h1>Каталог товаров</h1><p class="muted">Модели Product и Category, сервис загрузки и фильтрации.</p></div><span class="tag"><?=count($catalog->all())?> позиций</span></header>
<section class="panel"><div class="grid"><div><div class="eyebrow">Всего товаров</div><div class="price"><?=count($catalog->all())?></div></div><div><div class="eyebrow">Активные товары</div><div class="price"><?=$activeCount?></div></div><div><div class="eyebrow">Средняя цена выборки</div><div class="price"><?=e(number_format($average,2,',',' '))?> ₽</div></div></div>
<form method="get" action="/" class="field"><label for="category">Фильтр по категории</label><div class="grid"><select name="category" id="category"><option value="">Все категории</option><?php foreach($catalog->categories() as $category):?><option value="<?=e($category->id())?>" <?=$categoryId===$category->id()?'selected':''?>><?=e($category->name())?></option><?php endforeach;?></select><button class="btn" type="submit">Применить</button><a class="btn secondary" href="/">Сбросить</a></div></form></section>
<section class="grid"><?php foreach($products as $product):?><article class="card"><div class="eyebrow">Товар #<?=e($product->id())?></div><h2><?=e($product->name())?></h2><p class="price"><?=e($product->formattedPrice())?></p><p><?=e($product->categoryName())?></p><p><span class="tag"><?=$product->isActive()?'В продаже':'Неактивен'?></span></p><?php if($product->isActive()):?><p class="muted">Цена со скидкой 10%: <?=e(number_format($product->priceWithDiscount(10),2,',',' '))?> ₽</p><?php endif;?></article><?php endforeach;?><?php if($products===[]):?><div class="panel">В этой категории товаров нет.</div><?php endif;?></section><footer class="footer">Данные загружаются из products.json и categories.json. Требования к полям моделей читаются из class_requirements.csv.</footer></div></body></html>
