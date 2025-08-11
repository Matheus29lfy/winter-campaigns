<?php namespace AlpesOne\Campanhas\Models;

use Model;

class Campaign extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    /**
     * Nome da tabela no banco.
     */
    public $table = 'alpesone_campanhas_campaigns';

    /**
     * Regras de validação.
     */
    public $rules = [
        'name' => 'required',
        'slug' => 'required|unique:alpesone_campanhas_campaigns',
    ];

    /**
     * Campos que serão automaticamente convertidos para array/JSON.
     */
    protected $jsonable = [
        'section_1',
        'section_2',
        'section_3',
        'footer'
    ];

    /**
     * Relacionamentos com upload de arquivos (para banners, imagens etc).
     */
    public $attachOne = [
        'banner_desktop' => \System\Models\File::class,
        'banner_mobile'  => \System\Models\File::class,
        'footer_image'   => \System\Models\File::class,
    ];

    public $attachMany = [
        'section_2_gallery' => \System\Models\File::class, // galeria de imagens
        'section_3_images'  => \System\Models\File::class, // imagens de destaques
    ];

}
