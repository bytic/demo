<?php

declare(strict_types=1);

namespace App\Forms\Posts;

use App\Forms\AbstractModelForm;
use App\Models\Tags\Tags;
use Nip\Records\Locator\ModelLocator;

class DetailsForm extends AbstractModelForm
{
    public function initialize(): void
    {
        parent::initialize();
        $this->addClass('card', 'card-body', 'gap-3');
        $this->addInput('title', $this->getModelLabel('name'), true);
        $this->addInput('summary', $this->getModelLabel('summary'), true);
        $this->addTextarea('content', $this->getModelLabel('content'), true);
        $this->getElement('content')->setAttrib('rows', 14)->setOption('form-help', $this->getModelLabel('content.help'));
        $this->addInput('published_at', $this->getModelLabel('published_at'), true);
        $this->getElement('published_at')->setAttrib('type', 'datetime-local');
        $this->addInput('tags', $this->getModelLabel('tags'));
        $this->getElement('tags')->setOption('form-help', $this->getModelLabel('tags.help'));
        $this->addButton('save', translator()->trans('general.save'));
        $this->getButton('save')->addClass('btn', 'btn-primary');
    }

    protected function getDataFromModel()
    {
        parent::getDataFromModel();
        $post = $this->getModel();
        $date = strtotime((string) $post->published_at) ?: time();
        $this->getElement('published_at')->setValue(date('Y-m-d\TH:i', $date));
        if ($post->id) {
            $this->getElement('tags')->setValue(self::encode(implode(', ', $post->getTagNames())));
        }
    }

    public function processValidation(): void
    {
        parent::processValidation();
        foreach (['title' => 200, 'summary' => 255] as $name => $max) {
            if (mb_strlen($this->text($name)) > $max) {
                $this->addInputModelError($name, 'too_long', ['max' => $max]);
            }
        }
        if ($this->text('published_at') !== '' && !strtotime($this->text('published_at'))) {
            $this->addInputModelError('published_at', 'date');
        }
        foreach ($this->tagNames() as $name) {
            if (mb_strlen($name) > 50) {
                $this->addInputModelError('tags', 'too_long', ['max' => 50]);
            }
        }
    }

    public function saveToModel()
    {
        $post = $this->getModel();
        // Before the new values are set: finding a record again puts back the values of the database
        $slug = $post->getManager()->uniqueSlug($this->text('title'), (int) $post->id);
        parent::saveToModel();
        $post->slug = $slug;
        $post->published_at = date('Y-m-d H:i:s', strtotime($this->text('published_at')));
    }

    public function saveModel()
    {
        parent::saveModel();
        ModelLocator::get(Tags::class)->syncPost($this->getModel(), $this->tagNames());
    }

    protected function modelFields(): array
    {
        return ['title', 'summary', 'content'];
    }

    /**
     * @return string[]
     */
    private function tagNames(): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn (string $name) => mb_strtolower(trim($name)),
            explode(',', $this->text('tags'))
        ))));
    }
}
