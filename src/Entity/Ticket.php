
<?php
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Ticket implements NotifiableInterface
{
    private const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const STATUSES = ['ouvert', 'en_cours', 'ferme'];

    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;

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

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function getComments(): array
   {
    return $this->comments;
   }
    // ----- Display -----

    public function display(): void
    {
        echo "Ticket #{$this->id}" . PHP_EOL;
        echo "  Titre       : {$this->title}" . PHP_EOL;
        echo "  Description : {$this->description}" . PHP_EOL;
        echo "  Priorité    : {$this->priority}" . PHP_EOL;
        echo "  État        : {$this->status}" . PHP_EOL;
        echo "  Créateur    : {$this->creator->getPrenom()} {$this->creator->getNom()}" . PHP_EOL;

        if ($this->assignedTechnician !== null) {
            echo "  Technicien  : {$this->assignedTechnician->getPrenom()} {$this->assignedTechnician->getNom()}" . PHP_EOL;
        } else {
            echo "  Technicien  : Aucun technicien affecté" . PHP_EOL;
        }

        echo "Commentaires :" . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo "  - {$comment->getContent()} (par {$comment->getAuthor()->getPrenom()} {$comment->getAuthor()->getNom()})" . PHP_EOL;
        }

    }

    // ----- Modifications -----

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
    public function addComment(Comment $comment): void
    {
    $this->comments[] = $comment;
    }
    // ----- Technician assignment -----

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }
    
    public function getNotificationMessage(): string
    {
    return 'Le ticket #' . $this->id .
        ' "' . $this->title .
        '" est actuellement ' . $this->status . '.';
    }
}
