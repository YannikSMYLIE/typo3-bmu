<?php

declare(strict_types=1);

namespace Fixpunkt\FpBaseTemplate\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class Link extends AbstractEntity
{
    protected string $link = '';
    protected string $buttonText = '';
    protected string $buttonClass = '';

    public function getLink(): string
    {
        return $this->link;
    }

    public function getButtonText(): string
    {
        return $this->buttonText;
    }

    public function getButtonClass(): string
    {
        return $this->buttonClass;
    }
}
