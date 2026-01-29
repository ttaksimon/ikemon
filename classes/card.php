<?php
require_once "jsonstorage.php";

class Card
{
    public $name;
    public $type;
    public $hp;
    public $attack;
    public $defense;
    public $price;
    public $description;
    public $image;

    public function __construct($name = null, $type = null, $hp = null, $attack = null, 
        $defense = null, $price = null, $description = null, $image = null)
    {
        $this->name = $name;
        $this->type = $type;
        $this->hp = $hp;
        $this->attack = $attack;
        $this->defense = $defense;
        $this->price = $price;
        $this->description = $description;
        $this->image = $image;
    }

    public static function from_array(array $arr) : Card
    {
        $instance = new Card();
        $instance->name = $arr['name'] ?? null;
        $instance->type = $arr['type'] ?? null;
        $instance->hp = $arr['hp'] ?? null;
        $instance->attack = $arr['attack'] ?? null;
        $instance->defense = $arr['defense'] ?? null;
        $instance->price = $arr['price'] ?? null;
        $instance->description = $arr['description'] ?? null;
        $instance->image = $arr['image'] ?? null;
        return $instance;
    }

    public static function from_object(object $obj) : Card
    {
        return self::from_array((array) $obj);
    }
}

class CardRepository
{
    private $storage;
    public function __construct()
    {
        $this->storage = new JsonStorage("data/cards.json");
    }
    private function convert(array $arr) : array
    {
        return array_map([Card::class, 'from_object'], $arr);
    }
    public function all()
    {
        return $this->convert($this->storage->all());
    }
    public function add(Card $card) : string
    {
        return $this->storage->insert($card);
    }
    public function getCardsByType(string $type = null): array
    {
        return $this->convert($this->storage->filter(function ($card) use ($type) {
            return $card->type === $type;
        }));
    }
}
?>