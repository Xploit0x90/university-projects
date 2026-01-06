<?php
class OrderModel {
    public function getAllPizzas(): array {
        return [
            [
                'name' => 'Salami',
                'image' => 'images/salami.png',
                'price' => '8.57',
                'alt' => 'salami',
                'title' => 'pizza-salami'
            ],
            [
                'name' => 'Vagetaria',
                'image' => 'images/vagetaria.png',
                'price' => '8.57',
                'alt' => 'Vagetaria',
                'title' => 'Pizza-Vagetaria'
            ],
            [
                'name' => 'schinken',
                'image' => 'images/schinken.png',
                'price' => '8.57',
                'alt' => 'schinken',
                'title' => 'pizza-schinken'
            ]
        ];
    }
}