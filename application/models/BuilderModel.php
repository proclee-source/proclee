<?php
class BuilderModel extends CI_Model {

    // Get list of active states (delete_status = 2 means active)
    public function getStates() {
        return $this->db->get_where('tbl_state', ['delete_status' => '2'])->result();
    }

    // Insert a builder and return its ID if successful
    public function insertBuilder($builder_data) {
        $this->db->insert('tbl_builders', $builder_data);

        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        } else {
            return false;
        }
    }

    // Insert a project and return its ID
    public function insertProject($data) {
        $this->db->insert('tbl_projects', $data);
        return $this->db->insert_id();
    }

    // Insert a document record
    public function insertDocument($data) {
        return $this->db->insert('tbl_documents', $data);
    }

    // Main method to get all builders with their projects and document count
    public function get_all_builders_with_projects_and_docs() {
        // Fetch all builders
        $builders = $this->db->get('tbl_builders')->result();
    
        foreach ($builders as $builder) {
            // Ensure state and city are available
            if (!empty($builder->sid)) {
                $builder->state_name = $this->get_state_name($builder->sid);  // Assuming you have a method to get state name by ID
            } else {
                $builder->state_name = 'Unknown State'; // Default value if no state is found
            }
    
            if (!empty($builder->cid)) {
                $builder->city_name = $this->get_city_name($builder->cid);    // Assuming you have a method to get city name by ID
            } else {
                $builder->city_name = 'Unknown City'; // Default value if no city is found
            }
    
            // Set builder_name to the correct field (name)
            $builder->builder_name = $builder->name; // Use 'name' field from the database
    
            // Fetch projects by builder ID
            $builder->projects = $this->get_projects_by_builder($builder->id);
    
            foreach ($builder->projects as $project) {
                // Fetch documents for each project
                $project->documents = $this->get_documents_by_project($project->id);
            }
        }
    
        return $builders;
    }
    
    // BuilderModel.php

// Insert builder into pending_builders table
public function insertPendingBuilder($builder_data) {
    $this->db->insert('pending_builders', $builder_data);
    return $this->db->insert_id(); // Return the inserted builder ID
}

// Insert project into pending_projects table
public function insertPendingProject($project_data) {
    $this->db->insert('pending_projects', $project_data);
    return $this->db->insert_id(); // Return the inserted project ID
}

// Insert document into pending_documents table
public function insertPendingDocument($document_data) {
    $this->db->insert('pending_documents', $document_data);
}

// Get all pending builders for the view
public function get_all_pending_builders() {
    return $this->db->get('pending_builders')->result(); // Fetch all pending builders
}
public function getPendingBuildersWithDetails() {
    $builders = $this->db->get('pending_builders')->result();
    
        foreach ($builders as $builder) {
            // Ensure state and city are available
            if (!empty($builder->sid)) {
                $builder->state_name = $this->get_state_name($builder->sid);  // Assuming you have a method to get state name by ID
            } else {
                $builder->state_name = 'Unknown State'; // Default value if no state is found
            }
    
            if (!empty($builder->cid)) {
                $builder->city_name = $this->get_city_name($builder->cid);    // Assuming you have a method to get city name by ID
            } else {
                $builder->city_name = 'Unknown City'; // Default value if no city is found
            }
    
            // Set builder_name to the correct field (name)
            $builder->builder_name = $builder->name; // Use 'name' field from the database
    
            // Fetch projects by builder ID
            $builder->projects = $this->get_projects_by_builder($builder->id);
    
            foreach ($builder->projects as $project) {
                // Fetch documents for each project
                $project->documents = $this->get_documents_by_project($project->id);
            }
        }
    
        return $builders;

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

    return null;
}

public function getPendingProjectsByBuilder($builder_id) {
    $this->db->where('builder_id', $builder_id);
    // $this->db->where('status', 'pending');
    $query = $this->db->get('pending_projects');
    return $query->result();
}
public function getPendingDocumentsByProject($project_id) {
    $this->db->where('project_id', $project_id);
    $query = $this->db->get('pending_documents'); // Use the correct pending documents table name
    return $query->result();
}

public function getPendingBuilderById($builder_id) {
    $this->db->select('pending_builders.*, tbl_city.name as city_name, ');
    $this->db->from('pending_builders');
    $this->db->join('tbl_city', 'tbl_city.cid = pending_builders.cid', 'left');
    $this->db->join('tbl_state', 'tbl_state.st_id = tbl_city.st_id', 'left');
    $this->db->where('pending_builders.id', $builder_id);
    // $this->db->where('pending_builders.status', 'pending');
    $query = $this->db->get();
    return $query->row();  // return a single builder row
}

public function deletePendingData($builder_id) {
    // Delete the builder from the pending table
    $this->db->where('id', $builder_id);
    $this->db->delete('pending_builders');

    // Delete the related pending projects for the builder
    $this->db->where('builder_id', $builder_id); // Assuming the project table uses builder_id
    $this->db->delete('pending_projects');

    // Delete documents associated with the projects of the builder
    $this->db->where('project_id IN (SELECT id FROM pending_projects WHERE builder_id = ' . $builder_id . ')');
    $this->db->delete('pending_documents');
}



// Delete pending builder
public function deletePendingBuilder($id) {
    $this->db->where('id', $id);
    $this->db->delete('pending_builders');
}

// Delete pending projects by builder ID
public function deletePendingProjectsByBuilder($builder_id) {
    $this->db->where('builder_id', $builder_id);
    $this->db->delete('pending_projects');
}

// Delete pending documents by project ID
public function deletePendingDocumentsByProjects($projects) {
    foreach ($projects as $project) {
        $this->db->where('project_id', $project->id);
        $this->db->delete('pending_documents');
    }
}


    // Get a single state's name from its ID
    public function get_state_name($state_id) {
        $state = $this->db->where(['st_id' => $state_id, 'delete_status' => '2'])->get('tbl_state')->row();
        return $state ? $state->st_name : 'Unknown State';
    }
    

    // Get a single city's name from its ID
    public function get_city_name($city_id) {
        $city = $this->db->where('cid', $city_id)->get('tbl_city')->row();
        return $city ? $city->name : 'Unknown City';
    }

    // Get all projects associated with a builder
    public function get_projects_by_builder($builder_id) {
        return $this->db->where('builder_id', $builder_id)->get('tbl_projects')->result();
    }

    // Get all documents for a specific project
    public function get_documents_by_project($project_id) {
        return $this->db->where('project_id', $project_id)->get('tbl_documents')->result();
    }
}
