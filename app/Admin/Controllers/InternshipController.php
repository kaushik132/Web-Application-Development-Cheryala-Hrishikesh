<?php

namespace App\Admin\Controllers;

use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Show;
use \App\Models\Internship;

class InternshipController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Internship';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Internship());

        $grid->column('id', __('Id'));
        $grid->column('company_name', __('Company name'));
        $grid->column('position_title', __('Position title'));
        $grid->column('location', __('Location'));
        $grid->column('duration', __('Duration'));
        $grid->column('stipend', __('Stipend'));
        $grid->column('description', __('Description'));
        $grid->column('category', __('Category'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Internship::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('company_name', __('Company name'));
        $show->field('position_title', __('Position title'));
        $show->field('location', __('Location'));
        $show->field('duration', __('Duration'));
        $show->field('stipend', __('Stipend'));
        $show->field('description', __('Description'));
        $show->field('category', __('Category'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Internship());

        $form->text('company_name', __('Company name'));
        $form->text('position_title', __('Position title'));
        $form->text('location', __('Location'));
        $form->text('duration', __('Duration'));
        $form->text('stipend', __('Stipend'));
        $form->textarea('description', __('Description'));
        $form->text('category', __('Category'));

        return $form;
    }
}
