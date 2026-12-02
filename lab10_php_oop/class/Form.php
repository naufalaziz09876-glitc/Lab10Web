<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attrs: ["required" => true, "placeholder" => "..."]
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    public function setValues(array $values) { $this->values = $values; }
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $n => $v) {
            echo '<input type="hidden" name="' . $this->e($n) . '" value="' . $this->e($v) . '">';
        }
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $rawName = $field["name"];
            $name = $this->e($rawName);
            $val = $this->values[$rawName] ?? ($field["type"] === "checkbox" ? [] : "");
            $req = !empty($field["attrs"]["required"]) ? " required" : "";
            $ph = isset($field["attrs"]["placeholder"])
                ? ' placeholder="' . $this->e($field["attrs"]["placeholder"]) . '"' : "";

            echo '<tr><td><label>' . $this->e($field["label"])
                . (!empty($field["attrs"]["required"]) ? ' *' : '')
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . $ph . '>'
                        . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $val = (array)$val;
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $val), true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    // password tidak pernah diisi ulang
                    echo '<input type="password" name="' . $name . '"' . $req . $ph . '>';
                    break;
                default: // text, date, email, number
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name
                        . '" value="' . $this->e(is_array($val) ? "" : $val) . '"' . $req . $ph . '>';
            }
            if (!empty($this->errors[$rawName])) {
                echo '<div class="error">' . $this->e($this->errors[$rawName]) . '</div>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
