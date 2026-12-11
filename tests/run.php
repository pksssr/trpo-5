<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Service/CatalogService.php';
$catalog=new CatalogService(__DIR__.'/../data');
if(count($catalog->all())!==12)throw new RuntimeException('Ожидалось 12 товаров.');
if(count($catalog->categories())!==3)throw new RuntimeException('Ожидалось 3 категории.');
if(count($catalog->activeProducts())!==10)throw new RuntimeException('Ожидалось 10 активных товаров.');
if($catalog->countByCategory(2)!==4)throw new RuntimeException('Неверное количество товаров категории 2.');
if(count($catalog->requirements()['Product']??[])!==4)throw new RuntimeException('Не прочитаны требования к Product.');
if(abs($catalog->averagePrice()-1192.75)>0.001)throw new RuntimeException('Средняя цена рассчитана неверно.');
if(abs($catalog->all()[0]->priceWithDiscount(10)-392.85)>0.001)throw new RuntimeException('Скидка рассчитана неверно.');
$uncategorized=new Product(99,'Без категории',10,1,true);
if($uncategorized->categoryName()!=='Без категории')throw new RuntimeException('Не обработана отсутствующая связь с категорией.');
try{new Product(0,'Ошибка',10,1,true);throw new RuntimeException('Некорректный ID принят.');}catch(InvalidArgumentException){}
try{new Product(1,'Товар',-1,1,true);throw new RuntimeException('Отрицательная цена принята.');}catch(InvalidArgumentException){}
try{$catalog->all()[0]->priceWithDiscount(120);throw new RuntimeException('Некорректная скидка принята.');}catch(InvalidArgumentException){}
echo "OK: 12 products, categories, active filter, requirements CSV and constructor boundaries.\n";
