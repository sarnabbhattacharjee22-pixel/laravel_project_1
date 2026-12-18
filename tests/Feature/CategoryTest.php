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
        ->assertSee('action="'.route('category.store').'"', false)
        ->assertSee('method="POST"', false)
        ->assertSee('data-subcategory-action="'.route('category.subcategories.store').'"', false);

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    $categorySelect = $xpath->query('//select[@id="category_id"]')->item(0);
    $dashboardMenuItem = $xpath->query('//li[.//div[normalize-space(.) = "Dashboard"]]')->item(0);
    $categoryMenuItem = $xpath->query('//li[.//div[normalize-space(.) = "Category"]]')->item(0);

    expect($categorySelect)->not->toBeNull();
    expect($categorySelect->hasAttribute('disabled'))->toBeTrue();
    expect($dashboardMenuItem)->not->toBeNull();
    expect($dashboardMenuItem->getAttribute('class'))->not->toContain('active');
    expect($categoryMenuItem)->not->toBeNull();
    expect($categoryMenuItem->getAttribute('class'))->toContain('active');

    $this->actingAs($user)
        ->get('/admin/category')
        ->assertOk()
        ->assertSeeText('Create Category');
});

it('renders existing categories and subcategories in the selectable tree', function () {
    $user = User::factory()->create();
    $category = new Category;
    $category->category_name = 'Books';
    $category->save();

    $subcategory = new Category;
    $subcategory->category_id = $category->id;
    $subcategory->sub_category_name = 'Fiction';
    $subcategory->save();

    $secondSubcategory = new Category;
    $secondSubcategory->category_id = $category->id;
    $secondSubcategory->sub_category_name = 'Nonfiction';
    $secondSubcategory->save();

    $nestedSubcategory = new Category;
    $nestedSubcategory->category_id = $subcategory->id;
    $nestedSubcategory->sub_category_name = 'Literary';
    $nestedSubcategory->save();

    $response = $this->actingAs($user)->get(route('category.index'));

    $response
        ->assertOk()
        ->assertSeeText('Books')
        ->assertSeeText('Fiction')
        ->assertSeeText('Nonfiction')
        ->assertSeeText('Literary')
        ->assertSee('name="category_selection"', false)
        ->assertSee(route('category.destroy', $nestedSubcategory->id), false)
        ->assertSee('Books &gt; Fiction &gt; Literary', false);

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);
    $categorySelect = $xpath->query('//select[@id="category_id"]')->item(0);

    expect($categorySelect)->not->toBeNull();
    expect($categorySelect->hasAttribute('disabled'))->toBeFalse();
});

it('restores subcategory entry mode after validation redirects', function () {
    $user = User::factory()->create();
    $category = new Category;
    $category->category_name = 'Books';
    $category->save();

    $subcategory = new Category;
    $subcategory->category_id = $category->id;
    $subcategory->sub_category_name = 'Fiction';
    $subcategory->save();

    $response = $this->actingAs($user)
        ->withSession([
            '_old_input' => [
                'category_id' => $subcategory->id,
                'sub_category_name' => 'Literary',
            ],
        ])
        ->get(route('category.index'));

    $response
        ->assertOk()
        ->assertSee('action="'.route('category.subcategories.store').'"', false)
        ->assertSee('name="sub_category_name"', false)
        ->assertSee('value="Literary"', false)
        ->assertSee('Books &gt; Fiction', false);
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

it('creates a subcategory under an existing subcategory', function () {
    $user = User::factory()->create();
    $category = new Category;
    $category->category_name = 'Books';
    $category->save();

    $subcategory = new Category;
    $subcategory->category_id = $category->id;
    $subcategory->sub_category_name = 'Fiction';
    $subcategory->save();

    $this->actingAs($user)
        ->from(route('category.index'))
        ->post(route('category.subcategories.store'), [
            'category_id' => $subcategory->id,
            'sub_category_name' => 'Literary',
        ])
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success', 'Subcategory created successfully.');

    $this->assertDatabaseHas('categories', [
        'category_id' => $subcategory->id,
        'sub_category_name' => 'Literary',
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

it('deletes a category and its subcategories', function () {
    $user = User::factory()->create();
    $category = new Category;
    $category->category_name = 'Books';
    $category->save();

    $subcategory = new Category;
    $subcategory->category_id = $category->id;
    $subcategory->sub_category_name = 'Fiction';
    $subcategory->save();

    $nestedSubcategory = new Category;
    $nestedSubcategory->category_id = $subcategory->id;
    $nestedSubcategory->sub_category_name = 'Literary';
    $nestedSubcategory->save();

    $this->actingAs($user)
        ->delete(route('category.destroy', $category))
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success', 'Category deleted successfully.');

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    $this->assertDatabaseMissing('categories', ['id' => $subcategory->id]);
    $this->assertDatabaseMissing('categories', ['id' => $nestedSubcategory->id]);
});

it('deletes a selected subcategory without deleting its parent', function () {
    $user = User::factory()->create();
    $category = new Category;
    $category->category_name = 'Books';
    $category->save();

    $subcategory = new Category;
    $subcategory->category_id = $category->id;
    $subcategory->sub_category_name = 'Fiction';
    $subcategory->save();

    $this->actingAs($user)
        ->delete(route('category.destroy', $subcategory))
        ->assertRedirect(route('category.index'))
        ->assertSessionHas('success', 'Category deleted successfully.');

    $this->assertDatabaseHas('categories', ['id' => $category->id]);
    $this->assertDatabaseMissing('categories', ['id' => $subcategory->id]);
});

it('redirects guests away from category deletion', function () {
    $this->delete(route('category.destroy', 1))
        ->assertRedirect(route('login'));
});
