<?php
/**
 * Classe de Validação
 * Valida dados de entrada
 */
class Validator {
    
    /**
     * Validar email
     */
    public static function email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validar telefone
     */
    public static function phone($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        return strlen($phone) >= 10 && strlen($phone) <= 11;
    }
    
    /**
     * Validar senha
     */
    public static function password($password) {
        return strlen($password) >= 6;
    }
    
    /**
     * Validar obrigatório
     */
    public static function required($value) {
        return !empty($value);
    }
    
    /**
     * Validar tamanho mínimo
     */
    public static function minLength($value, $min) {
        return strlen($value) >= $min;
    }
    
    /**
     * Validar tamanho máximo
     */
    public static function maxLength($value, $max) {
        return strlen($value) <= $max;
    }
    
    /**
     * Validar numérico
     */
    public static function numeric($value) {
        return is_numeric($value);
    }
    
    /**
     * Validar data
     */
    public static function date($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
    
    /**
     * Validar hora
     */
    public static function time($time) {
        $t = DateTime::createFromFormat('H:i:s', $time);
        if (!$t) {
            $t = DateTime::createFromFormat('H:i', $time);
        }
        return $t !== false;
    }
    
    /**
     * Validar rating (1-5)
     */
    public static function rating($rating) {
        return is_numeric($rating) && $rating >= 1 && $rating <= 5;
    }
    
    /**
     * Validar campos múltiplos
     */
    public static function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            
            foreach ($fieldRules as $rule) {
                $ruleName = $rule;
                $ruleParam = null;
                
                if (is_array($rule)) {
                    $ruleName = $rule[0];
                    $ruleParam = $rule[1];
                }
                
                switch ($ruleName) {
                    case 'required':
                        if (!self::required($value)) {
                            $errors[$field] = "O campo {$field} é obrigatório.";
                        }
                        break;
                    
                    case 'email':
                        if ($value && !self::email($value)) {
                            $errors[$field] = "Email inválido.";
                        }
                        break;
                    
                    case 'phone':
                        if ($value && !self::phone($value)) {
                            $errors[$field] = "Telefone inválido.";
                        }
                        break;
                    
                    case 'password':
                        if ($value && !self::password($value)) {
                            $errors[$field] = "A senha deve ter no mínimo 6 caracteres.";
                        }
                        break;
                    
                    case 'min':
                        if ($value && !self::minLength($value, $ruleParam)) {
                            $errors[$field] = "O campo deve ter no mínimo {$ruleParam} caracteres.";
                        }
                        break;
                    
                    case 'max':
                        if ($value && !self::maxLength($value, $ruleParam)) {
                            $errors[$field] = "O campo deve ter no máximo {$ruleParam} caracteres.";
                        }
                        break;
                    
                    case 'numeric':
                        if ($value && !self::numeric($value)) {
                            $errors[$field] = "O campo deve ser numérico.";
                        }
                        break;
                    
                    case 'date':
                        if ($value && !self::date($value)) {
                            $errors[$field] = "Data inválida.";
                        }
                        break;
                    
                    case 'time':
                        if ($value && !self::time($value)) {
                            $errors[$field] = "Hora inválida.";
                        }
                        break;
                    
                    case 'rating':
                        if ($value && !self::rating($value)) {
                            $errors[$field] = "Avaliação deve ser entre 1 e 5.";
                        }
                        break;
                }
                
                // Se já tem erro neste campo, não precisa validar outras regras
                if (isset($errors[$field])) {
                    break;
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitizar string
     */
    public static function sanitizeString($string) {
        return htmlspecialchars(strip_tags(trim($string)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Sanitizar email
     */
    public static function sanitizeEmail($email) {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    }
}
