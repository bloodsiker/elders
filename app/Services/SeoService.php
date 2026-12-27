<?php

namespace App\Services;

/**
 * Per-request SEO data rendered by layout/base: title, description, keywords,
 * canonical URL, robots directive and the Open Graph image/type.
 */
class SeoService
{
    private string $title = 'Elders — справочники по браузерным играм';
    private string $description = 'Справочники клана Elders по браузерным играм «Вечность» (Eternum) и «Сказание»: монстры, предметы, карты, квесты.';
    private string $keywords = 'Вечность, Eternum, Сказание, браузерная игра, справочник, Elders';
    private ?string $canonical = null;
    private string $robots = 'index,follow';
    private ?string $image = null;
    private string $type = 'website';

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = trim(preg_replace('/\s+/u', ' ', strip_tags($description)));

        return $this;
    }

    public function getKeywords(): string
    {
        return $this->keywords;
    }

    public function setKeywords(string $keywords): self
    {
        $this->keywords = $keywords;

        return $this;
    }

    /** Defaults to the current URL without query string. */
    public function getCanonical(): string
    {
        return $this->canonical ?? url()->current();
    }

    public function setCanonical(?string $canonical): self
    {
        $this->canonical = $canonical;

        return $this;
    }

    public function getRobots(): string
    {
        return $this->robots;
    }

    /** Search results, filtered lists etc.: keep out of the index but let crawlers follow links. */
    public function noIndex(): self
    {
        $this->robots = 'noindex,follow';

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image ?: null;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    // ----- legacy helpers kept for the «Сказание» controller -----

    public function addBeforeTitle(string $title): self
    {
        $this->title .= $title;

        return $this;
    }

    public function addAfterTitle(string $title): self
    {
        $this->title = $title . $this->title;

        return $this;
    }
}
