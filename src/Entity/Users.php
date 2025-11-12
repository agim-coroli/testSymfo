<?php

namespace App\Entity;

use App\Repository\UsersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsersRepository::class)]
class Users
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $password = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $registered_at = null;

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private ?int $role = 0;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $email_token = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $email_token_expires = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private ?bool $email_verified = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $reset_token = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $reset_token_expires = null;

    /**
     * @var Collection<int, Recipe>
     */
    #[ORM\OneToMany(targetEntity: Recipe::class, mappedBy: 'user')]
    private Collection $recipes;

    /**
     * @var Collection<int, Comments>
     */
    #[ORM\OneToMany(targetEntity: Comments::class, mappedBy: 'user_id')]
    private Collection $recipe_id;

    public function __construct()
    {
        $this->recipes = new ArrayCollection();
        $this->recipe_id = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getRegisteredAt(): ?\DateTimeImmutable
    {
        return $this->registered_at;
    }

    public function setRegisteredAt(\DateTimeImmutable $registered_at): static
    {
        $this->registered_at = $registered_at;

        return $this;
    }

    public function getRole(): ?int
    {
        return $this->role;
    }

    public function setRole(int $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getEmailToken(): ?string
    {
        return $this->email_token;
    }

    public function setEmailToken(string $email_token): static
    {
        $this->email_token = $email_token;

        return $this;
    }

    public function getEmailTokenExpires(): ?\DateTimeImmutable
    {
        return $this->email_token_expires;
    }

    public function setEmailTokenExpires(?\DateTimeImmutable $email_token_expires): static
    {
        $this->email_token_expires = $email_token_expires;

        return $this;
    }

    public function isEmailVerified(): ?bool
    {
        return $this->email_verified;
    }

    public function setEmailVerified(bool $email_verified): static
    {
        $this->email_verified = $email_verified;

        return $this;
    }

    public function getResetToken(): ?string
    {
        return $this->reset_token;
    }

    public function setResetToken(?string $reset_token): static
    {
        $this->reset_token = $reset_token;

        return $this;
    }

    public function getResetTokenExpires(): ?\DateTimeImmutable
    {
        return $this->reset_token_expires;
    }

    public function setResetTokenExpires(?\DateTimeImmutable $reset_token_expires): static
    {
        $this->reset_token_expires = $reset_token_expires;

        return $this;
    }

    /**
     * @return Collection<int, Recipe>
     */
    public function getRecipes(): Collection
    {
        return $this->recipes;
    }

    public function addRecipe(Recipe $recipe): static
    {
        if (!$this->recipes->contains($recipe)) {
            $this->recipes->add($recipe);
            $recipe->setUser($this);
        }

        return $this;
    }

    public function removeRecipe(Recipe $recipe): static
    {
        if ($this->recipes->removeElement($recipe)) {
            // set the owning side to null (unless already changed)
            if ($recipe->getUser() === $this) {
                $recipe->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Comments>
     */
    public function getRecipeId(): Collection
    {
        return $this->recipe_id;
    }

    public function addRecipeId(Comments $recipeId): static
    {
        if (!$this->recipe_id->contains($recipeId)) {
            $this->recipe_id->add($recipeId);
            $recipeId->setUserId($this);
        }

        return $this;
    }

    public function removeRecipeId(Comments $recipeId): static
    {
        if ($this->recipe_id->removeElement($recipeId)) {
            // set the owning side to null (unless already changed)
            if ($recipeId->getUserId() === $this) {
                $recipeId->setUserId(null);
            }
        }

        return $this;
    }
}
