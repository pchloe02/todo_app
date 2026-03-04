<?php 

abstract class Table {
    protected $table_name;

    public function __set($name, $value) {
        $this->$name = $value;
    }

    public function __get ($name) {
            if (isset($this->$name))
			return $this->$name;
		elseif(method_exists(get_called_class(), $name))
		{
			return $this->$name();
		}
    }

    public function hydrate() {
        $sql = 'SELECT * FROM ' .static::TABLE_NAME. ' WHERE ' .static::PRIMARY_KEY. '=' .$this->{static::PRIMARY_KEY};
        $data = my_fetch_array($sql);

        foreach ($data[0] as $key => $value) {
            $this->$key = $value;
        }
    }

    static public function all() {
        $sql = 'SELECT * FROM ' .static::TABLE_NAME;
        $data = my_fetch_array($sql);
        $results = [];

        foreach ($data as $row) {
            $result = new static(null);
            foreach ($row as $key => $value) {
                $result->$key = $value;
            }
            $results[] = $result;
        }

        return $results;
    }

    	public function save()
	{
		if (empty($this->{static::PRIMARY_KEY}))
		{
			// INSERT
			$query = "INSERT INTO ".static::TABLE_NAME." (";
			// liste de champ
			$first = true;
			foreach (static::FIELDS as $field)
			{
				if ($first == true)
					$first = false;
				else
					$query .= ', ';
				$query .= $field;
			}
			$query .= ") VALUES (";
			// liste de valeur
			$first = true;
			foreach (static::FIELDS as $field)
			{
				if ($first == true)
					$first = false;
				else
					$query .= ', ';
				$query .= "'".$this->$field."'";
			}
			$query .= ")";
			my_query($query);
			$this->{static::PRIMARY_KEY} = my_insert_id();
		}
	}

}