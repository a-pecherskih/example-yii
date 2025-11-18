<?php

namespace app\apps\Domain\Entity;

use app\apps\Domain\ValueObject\StringValue;

class FileEntity
{
    private ?int $id = null;

    public function __construct(
        public StringValue $category,
        public int         $fileSize,
        public StringValue $contentType,
        public StringValue $subdir,
        public StringValue $filename,
        public StringValue $originalName,
        public ?int        $height = null,
        public ?int        $width = null
    )
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): string
    {
        return $this->category->getValue();
    }

    public function getFileSize(): int
    {
        return $this->fileSize;
    }

    public function getContentType(): string
    {
        return $this->contentType->getValue();
    }

    public function getSubdir(): string
    {
        return $this->subdir->getValue();
    }

    public function getFilename(): string
    {
        return $this->filename->getValue();
    }

    public function getOriginalName(): string
    {
        return $this->originalName->getValue();
    }

    public function getHeight(): ?int
    {
        return $this->height;
    }

    public function getWidth(): ?int
    {
        return $this->width;
    }
}