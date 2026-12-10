<?php
namespace App\Abstracts\V2;
use App\Traits\Translations;
use App\Models\Common\Report as Model;

abstract class Report
{
    use Translations;
    public $model;

    public $default_name;


    public $category;

    public $category_description;

    public $icon;

    public $type;

    public $headers = [];

    

    public function __construct(Model $model = null, $load_data = true)
    {
        $this->model = $model;

       
    }


    abstract public function getData();



    public function formatMoney($amount = 0)
    {
        return money($amount, setting('default.currency'), true)->format();
    }

    public function getIcon()
    {
        return $this->icon;
    }

    public function getCategory()
    {
        return trans($this->category);
    }

    public function getCategoryDescription()
    {
        if (!empty($this->category_description)) {
            return trans($this->category_description);
        }

        return $this->findTranslation([
            $this->category . '_desc',
            $this->category . '_description',
        ]);
    }

    public function getTableHeader()
    {
        return $this->headers;
    }


    public function paginate($data)
    {
        $perPage = request()->filled('per_page') ? request()->per_page : 1;
        $page = request()->filled('page') ? request()->page : 1;
        $offset = ($page - 1) * $perPage;
        $items = collect($data)->slice($offset, $perPage)->values(); // Use slice and values
        $total = count($data);
        $total_pages = ceil($total / $perPage);

       
        return [
            "headers" => $this->getTableHeader(),
            'data' => $items,
            "current_page" => $page,
            "per_page" => $perPage,
            "total" => $total,
            "total_pages" => $total_pages,
        ];
    }
}
