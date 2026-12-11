<?php
declare(strict_types=1);
require_once __DIR__ . '/../Model/Product.php';
final class CatalogService
{
    /** @var list<Product> */ private array $products = [];
    /** @var array<int,Category> */ private array $categories = [];
    /** @var array<string,array{type:string,required:bool}> */ private array $requirements = [];
    public function __construct(private string $dataDirectory)
    {
        $this->loadRequirements(); $this->loadCategories(); $this->loadProducts();
    }
    private function readJson(string $file): array
    {
        $path=$this->dataDirectory.'/'.$file;
        if(!is_file($path)) throw new RuntimeException("Не найден файл {$file}.");
        $data=json_decode((string)file_get_contents($path),true,flags:JSON_THROW_ON_ERROR);
        if(!is_array($data)) throw new UnexpectedValueException("Файл {$file} должен содержать массив.");
        return $data;
    }
    private function loadRequirements(): void
    {
        $handle=fopen($this->dataDirectory.'/class_requirements.csv','rb');
        if($handle===false) throw new RuntimeException('Не удалось открыть class_requirements.csv.');
        try {
            $header=fgetcsv($handle,0,';'); if($header===false) return;
            $header[0]=preg_replace('/^\xEF\xBB\xBF/','',(string)$header[0]);
            while(($line=fgetcsv($handle,0,';'))!==false) {
                if(count($line)!==count($header)) continue;
                $row=array_combine($header,$line);
                if($row!==false) $this->requirements[$row['class']][$row['property']]=['type'=>$row['type'],'required'=>$row['required']==='yes'];
            }
        } finally { fclose($handle); }
    }
    private function loadCategories(): void
    {
        foreach($this->readJson('categories.json') as $row) {
            $category=new Category((int)$row['id'],(string)$row['name']); $this->categories[$category->id()]=$category;
        }
    }
    private function loadProducts(): void
    {
        foreach($this->readJson('products.json') as $row) {
            $categoryId=(int)($row['category_id']??0);
            $this->products[]=new Product((int)$row['id'],(string)$row['name'],(float)$row['price'],$categoryId,(bool)($row['active']??false),$this->categories[$categoryId]??null);
        }
    }
    /** @return list<Product> */ public function all(): array { return $this->products; }
    /** @return list<Category> */ public function categories(): array { return array_values($this->categories); }
    /** @return list<Product> */ public function activeProducts(): array { return array_values(array_filter($this->products,static fn(Product $p):bool=>$p->isActive())); }
    /** @return list<Product> */ public function filterByCategory(?int $categoryId): array
    {
        if($categoryId===null) return $this->products;
        return array_values(array_filter($this->products,static fn(Product $p):bool=>$p->belongsToCategory($categoryId)));
    }
    public function averagePrice(?array $products=null): float
    {
        $items=$products??$this->products; if($items===[]) return 0.0;
        return array_sum(array_map(static fn(Product $p):float=>$p->price(),$items))/count($items);
    }
    public function countByCategory(int $categoryId): int { return count($this->filterByCategory($categoryId)); }
    public function requirements(): array { return $this->requirements; }
}
