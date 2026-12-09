<?php

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    private int $id;
    private string $content;
    private User $author;
    private int $ticketId;

    public function __construct(int $id, string $content, User $author, int $ticketId)
    {
       $this->id = $id;
       $this->content = $content;
       $this->author = $author;
       $this->ticketId = $ticketId;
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
    
    public function getNotificationMessage(): string
    {  
       return "Un nouveau commentaire a été ajouté au ticket #" . $this->ticketId . ".";
    }
}