<?php namespace AlpesOne\Campanhas\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Campaign extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController'
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('AlpesOne.Campanhas', 'campanhas', 'campaign');
    }

    public function onEdit()
    {
        if (($id = post('id')) && ($record = Campaign::find($id))) {
            return Backend::redirect("alpesone/campanhas/campaign/update/$id");
        }
    }

    public function onDeleteSelected()
    {
        if (($checkedIds = post('checked')) && is_array($checkedIds) && count($checkedIds)) {
            foreach ($checkedIds as $id) {
                if ($record = Campaign::find($id)) {
                    $record->delete();
                }
            }
        }
        return ['#list' => $this->listRefresh()];
    }
}
