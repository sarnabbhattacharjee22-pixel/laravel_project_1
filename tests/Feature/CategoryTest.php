<?php

use App\Models\Category;
use App\Models\User;

it('renders the category page at the root and admin paths', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/category');

    $response
        ->assertOk()
        ->assertSeeText('Create Category')
        ->assertSee('href="'.route('category.index').'"', false);
    $response
        ->assertSee('action="'.route('category.store').'" method="POST"', false)
        ->assertSee('action="'.route('category.subcategories.store').'" method="POST"', false);

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    $dashboardMenuItem = $xpath->query('//li[.//div[normalize-space(.) = "Dashboard"]]')->item(0);
    $categoryMenuItem = $xpath->query('//li[.//div[normalize-space(.) = "Category"]]')->item(0);

    expect($dashboardMenuItem)->not->toBeNull();
    expect($dashboardMenuItem->getAttribute('class'))->not->toContain('active');
    expect($categoryMenuItem)->not->toBeNull();
    expect($categoryMenuItem->getAttribute('class'))->toContain('active');

    $this->actingAs($user)
        ->get('/admin/category')
        ->assertOk()
        ->assertSeeText('Create Category');
});

it('redirects guests away from the category page', function () {
    $this->get('/category')
        ->assertRedirect(route('login'));
});

it('creates a category from the category form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('category.index'))
        ->post(route('category.store'), [
            'category_name' => 'Books',
        ])
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success', 'Category created successfully.');

    $this->assertDatabaseHas('categories', [
        'category_name' => 'Books',
        'category_id' => null,
        'sub_category_name' => null,
    ]);
});

it('creates a subcategory under its selected category', function () {
    $user = User::factory()->create();
    $category = new Category;
    $category->category_name = 'Books';
    $category->save();

    $this->actingAs($user)
        ->from(route('category.index'))
        ->post(route('category.subcategories.store'), [
            'category_id' => $category->id,
            'sub_category_name' => 'Fiction',
        ])
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success', 'Subcategory created successfully.');

    $this->assertDatabaseHas('categories', [
        'category_id' => $category->id,
        'sub_category_name' => 'Fiction',
    ]);
});

it('rejects a subcategory that references a missing category', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('category.index'))
        ->post(route('category.subcategories.store'), [
            'category_id' => 'not-a-category',
            'sub_category_name' => 'Fiction',
        ])
        ->assertInvalid(['category_id']);

    $this->assertDatabaseMissing('categories', [
        'sub_category_name' => 'Fiction',
    ]);
});
