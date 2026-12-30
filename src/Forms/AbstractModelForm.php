<?php

declare(strict_types=1);

namespace App\Forms;

use Symfony\Component\Security\Csrf\CsrfToken;

/**
 * Form of a model, protected with Symfony's CSRF tokens.
 *
 * The elements of bytic/form HTML-encode what the visitor typed (and drop backslashes), and print
 * their value as it is. The models of this application hold plain text, so this class keeps the text
 * as it was typed and only encodes the copy that the element prints.
 */
abstract class AbstractModelForm extends \Nip_Form_Model
{
    /** @var array<string, string> */
    private array $submitted = [];

    public function initialize(): void
    {
        parent::initialize();
        $this->setRendererType('bootstrap5');
        $this->setMethod('post');
        $this->setAction('');
        $this->addHidden('_token', '_token');
        $this->getElement('_token')->setValue(app('security.csrf.token_manager')->getToken(static::class)->getValue());
    }

    /**
     * Other pages of a module can have a query string, so only a POST request submits this form.
     */
    public function submited(): bool
    {
        return request()->isMethod('POST') && parent::submited();
    }

    public function processValidation(): void
    {
        parent::processValidation();
        $token = new CsrfToken(static::class, $this->text('_token'));
        if (!app('security.csrf.token_manager')->isTokenValid($token)) {
            $this->addError('The form has expired. Please send it again.');
        }
    }

    /**
     * What the visitor typed.
     */
    protected function text(string $name): string
    {
        return $this->submitted[$name] ?? '';
    }

    protected function getDataFromRequest($request)
    {
        foreach ($this->getElements() as $name => $element) {
            $value = $request[$name] ?? '';
            $this->submitted[$name] = is_string($value) ? trim(str_replace("\r\n", "\n", $value)) : '';
            $element->setValue(self::encode($this->submitted[$name]));
        }
    }

    protected static function encode(?string $text): string
    {
        return htmlspecialchars((string) $text, ENT_QUOTES);
    }

    protected function getDataFromModel()
    {
        foreach ($this->modelFields() as $name) {
            $this->getElement($name)->setValue(self::encode($this->getModel()->{$name}));
        }
    }

    public function saveToModel()
    {
        foreach ($this->modelFields() as $name) {
            $this->getModel()->{$name} = $this->text($name);
        }
    }

    /**
     * @return string[] elements with the name of a column
     */
    abstract protected function modelFields(): array;
}
