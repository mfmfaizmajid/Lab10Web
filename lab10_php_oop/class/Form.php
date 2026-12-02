<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $value = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="oop-form">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req = !empty($field["required"]) ? ' required' : '';
            $val = $field["value"] ?? "";

            echo '<tr><td><label for="' . $name . '">' . $this->e($field["label"]) . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="5"' . $req . '>' . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$val === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$val === (string)$v) ? ' checked' : '';
                        echo '<label style="margin-right:12px;"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $req . '> ' . $this->e($label) . '</label>';
                    }
                    break;

                case "checkbox":
                    $valArray = is_array($val) ? $val : ($val !== "" ? explode(",", (string)$val) : []);
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, array_map('strval', $valArray), true) ? ' checked' : '';
                        echo '<label style="margin-right:12px;"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label>';
                    }
                    break;

                case "password":
                    echo '<input type="password" id="' . $name . '" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" id="' . $name . '" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" id="' . $name . '" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td></td><td><button type="submit" class="btn btn-primary">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
