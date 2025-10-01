<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ContactRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class ContactCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class ContactCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Contact::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/contact');
        CRUD::setEntityNameStrings('contact', 'contacts');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
protected function setupListOperation()
{
    CRUD::column('name')->label('Name');
    CRUD::column('email')->label('Email');
    CRUD::addColumn([
        'name' => 'image',
        'label' => 'Image',
        'type' => 'image',
        'prefix' => 'storage/',
        'height' => '60px',
        'width' => '60px',
    ]);
}


    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
  protected function setupCreateOperation()
{
    CRUD::setValidation(ContactRequest::class);

    CRUD::addField([
        'name' => 'name',
        'label' => 'Name',
        'type' => 'text',
    ]);

    CRUD::addField([
        'name' => 'email',
        'label' => 'Email',
        'type' => 'email',
        'attributes' => [
            'placeholder' => 'name@example.com',
        ],
    ]);

    CRUD::addField([
        'name' => 'image',
        'label' => 'Image',
        'type' => 'upload',
        'upload' => true,
        'disk' => 'public',
        'attributes' => [
            'accept' => 'image/*',
        ],
        'hint' => 'Only JPG, PNG, GIF (max 2MB)',
    ]);
}

protected function setupShowOperation()
{
    $this->crud->set('show.setFromDb', false);

    $this->crud->addColumn([
        'name'  => 'name',
        'label' => 'Name',
        'type'  => 'text',
    ]);

    $this->crud->addColumn([
        'name'  => 'email',
        'label' => 'Email',
        'type'  => 'email',
    ]);

    // 🖼️ Display image preview
    $this->crud->addColumn([
        'name'  => 'image',
        'label' => 'Image',
        'type'  => 'image',
        'prefix' => 'storage/', // 👈 adjust depending on where your file is stored
        'height' => '80px',
        'width'  => '80px',
    ]);

    $this->crud->addColumn([
        'name'  => 'created_at',
        'label' => 'Created',
        'type'  => 'datetime',
    ]);

    $this->crud->addColumn([
        'name'  => 'updated_at',
        'label' => 'Updated',
        'type'  => 'datetime',
    ]);
}


    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
