<?php

class Comment
{
    private int $id;
    private string $content;
    private User $author;

    public function __construct(int $id, string $content, User $author)
    {
        $this->id = $id;
        $this->content = $content;
        $this->author = $author;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function display(): void
    {
        echo "Commentaire #{$this->id}" . PHP_EOL;
        echo "Auteur : {$this->author->getPrenom()} {$this->author->getNom()}" . PHP_EOL;
        echo "Contenu : {$this->content}" . PHP_EOL;
    }
}