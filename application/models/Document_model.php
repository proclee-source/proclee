<?php
class Document_model extends CI_Model {

    // Fetch document details by document ID
    public function get_document_by_id($document_id)
    {
        $query = $this->db->get_where('tbl_documents', array('id' => $document_id));
        return $query->row();  // Return a single document object or NULL if not found
    }
    // In DocumentModel.php
public function get_documents_by_project($project_id)
{
    $this->db->select('id, name, file_path');
    $this->db->from('documents');
    $this->db->where('project_id', $project_id);
    $query = $this->db->get();

    return $query->result();
}

}
?>
