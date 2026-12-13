<?php
// controllers/category_controller.php
// Category functions used by the pages.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: form validation helpers, keeping delivery details in the session
// Independently developed: the layer between the actions and the classes, experience request fields and statuses, delivery areas and fees

require_once __DIR__ . '/../classes/category_class.php';

function add_category_ctr($name)
{
    $category = new category_class();
    return $category->add_category($name);
}

function update_category_ctr($id, $name)
{
    $category = new category_class();
    return $category->update_category($id, $name);
}

function category_exists_ctr($name, $exclude_id = 0)
{
    $category = new category_class();
    return $category->category_exists($name, $exclude_id);
}

function get_category_ctr($id)
{
    $category = new category_class();
    return $category->get_category($id);
}

function get_all_categories_ctr()
{
    $category = new category_class();
    return $category->get_all_categories();
}
