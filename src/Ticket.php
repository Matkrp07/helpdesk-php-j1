<?php

class Ticket
{
    private const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const STATUSES = ['ouvert', 'en_cours', 'ferme'];

    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;

        // On réutilise les méthodes pour ne pas dupliquer la validation
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    // ----- Getters -----

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // ----- Méthodes métier -----

    public function display(): void
    {
        echo "Ticket #{$this->id}" . PHP_EOL;
        echo "  Titre       : {$this->title}" . PHP_EOL;
        echo "  Description : {$this->description}" . PHP_EOL;
        echo "  Priorité    : {$this->priority}" . PHP_EOL;
        echo "  État        : {$this->status}" . PHP_EOL;
        echo PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->changeStatus('ferme');
    }
}