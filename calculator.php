<?php
class Calculator {
    public function calculate($expression) {
        // Sanitize: allow numbers and operators only
        $expression = preg_replace('/[^0-9\+\-\*\/.]/', '', $expression);
        
        if ($expression === "") return "";

        try {
            // Use @ to handle incomplete math strings during typing
            $result = @eval("return $expression;");
            
            if ($result === false || $result === null) return $expression;
            
            return (string)$result;
        } catch (Throwable $e) {
            return "Error";
        }
    }

    public function isValidInput($current, $new) {
        // Rule: Only minus can be first (for negative numbers)
        if ($current === "" && in_array($new, ['+', '*', '/', '.'])) return false;

        // Rule: Prevent consecutive operators
        $lastChar = substr($current, -1);
        $operators = ['+', '-', '*', '/', '.'];
        if (in_array($lastChar, $operators) && in_array($new, $operators)) return false;

        return true;
    }
}
?>