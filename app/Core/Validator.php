<?php

class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data, array $rules): Validator
    {
        $validator = new self($data);

        foreach ($rules as $field => $ruleString) {
            $rulesArray = explode('|', $ruleString);

            foreach ($rulesArray as $rule) {
                $validator->validateField($field, $rule);
            }
        }

        return $validator;
    }

    private function validateField(string $field, string $rule): void
    {
        $value = $this->data[$field] ?? null;
        $ruleParts = explode(':', $rule, 2);
        $ruleName = $ruleParts[0];
        $params = isset($ruleParts[1]) ? explode(',', $ruleParts[1]) : [];

        switch ($ruleName) {
            case 'required':
                if (trim((string) $value) === '') {
                    $this->errors[$field] = "Le champ {$field} est obligatoire.";
                }
                break;

            case 'email':
                if (trim((string) $value) !== '' && !filter_var(trim((string) $value), FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "L'adresse email est invalide.";
                }
                break;

            case 'confirmed':
                $confirmationField = $field . '_confirmation';
                $confirmationValue = $this->data[$confirmationField] ?? null;

                if ((string) $value !== (string) $confirmationValue) {
                    $this->errors[$field] = "La confirmation du champ {$field} ne correspond pas.";
                }
                break;

            case 'in':
                $allowed = $params;
                if (trim((string) $value) !== '' && !in_array((string) $value, $allowed, true)) {
                    $this->errors[$field] = "La valeur du champ {$field} est invalide.";
                }
                break;

            case 'integer':
                if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->errors[$field] = "Le champ {$field} doit être un entier.";
                }
                break;

            case 'between':
                if (isset($params[0], $params[1])) {
                    $min = (int) $params[0];
                    $max = (int) $params[1];
                    $intValue = (int) $value;
                    if ($intValue < $min || $intValue > $max) {
                        $this->errors[$field] = "Le champ {$field} doit être entre {$min} et {$max}.";
                    }
                }
                break;

            case 'min':
                if (isset($params[0])) {
                    $minLength = (int) $params[0];
                    if (strlen(trim((string) $value)) < $minLength) {
                        $this->errors[$field] = "Le champ {$field} doit contenir au moins {$minLength} caractères.";
                    }
                }
                break;

            case 'max':
                if (isset($params[0])) {
                    $maxLength = (int) $params[0];
                    if (strlen(trim((string) $value)) > $maxLength) {
                        $this->errors[$field] = "Le champ {$field} ne peut pas dépasser {$maxLength} caractères.";
                    }
                }
                break;

            case 'unique':
                if (isset($params[0])) {
                    $table = $params[0];
                    $column = isset($params[1]) ? $params[1] : $field;

                    $pdo = Database::getConnection();
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE {$column} = ?");
                    $stmt->execute([$value]);

                    if ($stmt->fetchColumn() > 0) {
                        $this->errors[$field] = "Cette valeur existe déjà pour le champ {$field}.";
                    }
                }
                break;
        }
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return !empty($this->errors) ? reset($this->errors) : '';
    }

    public function validated(): array
    {
        $validated = [];
        foreach ($this->data as $key => $value) {
            if (!isset($this->errors[$key])) {
                $validated[$key] = $value;
            }
        }
        return $validated;
    }
}