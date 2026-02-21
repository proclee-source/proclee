<?php
class Builder_model extends CI_Model {

    public function get_states() {
        return $this->db
            ->where('delete_status', '2')
            ->order_by('st_name', 'ASC') // Sorting states by name
            ->get('tbl_state')
            ->result();
    }

    public function get_cities_by_state($state_id) {
        return $this->db
            ->where(['st_id' => $state_id, 'delete_status' => '2'])
            ->order_by('name', 'ASC') // Sorting cities by name
            ->get('tbl_city')
            ->result();
    }

    public function get_builders_by_filters($city_id = null, $keyword = null) {
        $this->db->select('*');
        $this->db->from('tbl_builders');
    

    
        if ($keyword) {
            $this->db->like('name', $keyword);
        }
    
        return $this->db->get()->result();
    }
    
    
    public function get_builders_by_city($city_id) {
        return $this->db
            ->where('cid', $city_id)
            ->get('tbl_builders')
            ->result();
    }

    public function get_builder($builder_id) {
        return $this->db
            ->where('id', $builder_id)
            ->get('tbl_builders')
            ->row();
    }

    public function get_projects_by_builder($builder_id) {
        $this->db->select('*');
        $this->db->where('builder_id', $builder_id);
        $query = $this->db->get('tbl_projects');
        return $query->result(); // Returns an array of projects
    }
    
    public function get_project($project_id) {
        $this->db->select('*');
        $this->db->from('tbl_projects');
        $this->db->where('id', $project_id);
        $query = $this->db->get();

        return $query->row();
    }
    public function get_documents_by_project($project_id) {
        return $this->db
            ->where('project_id', $project_id)
            ->get('tbl_documents')
            ->result();
    }
    public function get_document_by_id($document_id)
    {
        // Query to fetch the document data
        $query = $this->db->get_where('tbl_documents', array('id' => $document_id));
        
        // Return the result as a single row
        return $query->row();  // Returns null if no document is found
    }
   

    public function delete_builder($builder_id) {
        // Step 1: Delete related documents by project_id (using subquery to find projects of the builder)
        $this->db->where('project_id IN (SELECT id FROM tbl_projects WHERE builder_id = ' . (int)$builder_id . ')');
        $this->db->delete('tbl_documents');
        
        // Step 2: Delete related projects of the builder
        $this->db->where('builder_id', $builder_id);
        $this->db->delete('tbl_projects');
    
        // Step 3: Finally, delete the builder
        $this->db->where('id', $builder_id);
        $this->db->delete('tbl_builders');
    }
    public function get_builder_by_id($builder_id) {
        $this->db->where('id', $builder_id);
        $query = $this->db->get('tbl_builders');
        return $query->row(); // Returns a single builder row
    }
   
    public function update_builder($builder_id, $builder_name, $cid) {
        $this->db->where('id', $builder_id)->update('tbl_builders', [
            'name' => $builder_name, // correct field name
            'cid' => $cid
        ]);
        
    }
    
    public function update_project($project_id, $project_name) {
        return $this->db->where('id', $project_id)
                        ->update('tbl_projects', ['name' => $project_name]);
    }

// In BuilderModel.php
public function get_builder_and_project_by_id($project_id)
{
    $this->db->select('builders.name as builder_name, projects.name as project_name');
    $this->db->from('projects');
    $this->db->join('builders', 'builders.id = projects.builder_id', 'left');
    $this->db->where('projects.id', $project_id);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->row();  // Return a single row
    }

    return null;  // Return null if no result
}

public function insert_builder($data) {
    $this->db->insert('tbl_builders', $data);
    return $this->db->insert_id();
}

public function insert_project($data) {
    $this->db->insert('tbl_projects', $data);
    return $this->db->insert_id();
}

public function insert_document($data) {
    $this->db->insert('tbl_documents', $data);
}
public function getAllBuilders() {
    return $this->db->get('tbl_builders')->result();
}

public function get_builders_with_project_count()
{
    $this->db->select('b.*, c.name as city_name, COUNT(p.id) as project_count');
    $this->db->from('tbl_builders b');
    $this->db->join('tbl_city c', 'c.cid = b.cid', 'left');
    $this->db->join('tbl_projects p', 'p.builder_id = b.id', 'left');
    $this->db->group_by('b.id');
    $this->db->order_by('b.name', 'ASC');

    return $this->db->get()->result();
}

       
}
?>
