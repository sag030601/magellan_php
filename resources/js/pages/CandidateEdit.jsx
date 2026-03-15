import React, { useState, useEffect } from 'react';
import { useParams } from 'react-router-dom';
import axios from 'axios';
import './CandidateEdit.css';

const CandidateEdit = () => {
  const { id: candidateId } = useParams(); // Get ID from URL params
  
  // State for main tabs
  const [activeMainTab, setActiveMainTab] = useState('basic_details');
  const [activeSeafarersTab, setActiveSeafarersTab] = useState('BasicDetail');

  // Form data states
  const [candidateData, setCandidateData] = useState({});
  const [formData, setFormData] = useState({
    fname: '',
    mname: '',
    lname: '',
    dob: '',
    gender: '',
    nationality: '',
    religion: '',
    marital_status: '',
    blood_group: '',
  });

  // Address data
  const [addressData, setAddressData] = useState({
    house_no: '',
    building_name: '',
    street_area: '',
    state: '',
    country: '',
    city: '',
    domestic_airport: '',
    international_airport: '',
    email: '',
    contact1: '',
    contact2: '',
  });

  // Additional info
  const [additionalInfo, setAdditionalInfo] = useState({
    height: '',
    weight: '',
    eye_color: '',
    hair_color: '',
    identification_mark: '',
    bmi: '',
    boiler_suit_size: '',
    shoe_size: '',
  });

  // Modal states
  const [showAddressModal, setShowAddressModal] = useState(false);
  const [showNokModal, setShowNokModal] = useState(false);
  const [showAdditionalModal, setShowAdditionalModal] = useState(false);
  const [showPassportModal, setShowPassportModal] = useState(false);
  const [showCdcModal, setShowCdcModal] = useState(false);
  const [showLicenseModal, setShowLicenseModal] = useState(false);

  // Data lists
  const [seafarersDocs, setSeafarersDocs] = useState([]);
  const [dceDocs, setDceDocs] = useState([]);
  const [valueCourses, setValueCourses] = useState([]);
  const [licenses, setLicenses] = useState([]);
  const [nokDocs, setNokDocs] = useState([]);
  const [countries, setCountries] = useState([]);
  const [documentTypes, setDocumentTypes] = useState([]);
  const [errors, setErrors] = useState([]);
  const [loading, setLoading] = useState(true);
  const [addedBy, setAddedBy] = useState(null);
  const [editedBy, setEditedBy] = useState(null);

  // Fetch candidate data on mount or when candidateId changes
  useEffect(() => {
    if (candidateId) {
      fetchCandidateData();
    }
  }, [candidateId]);

  const fetchCandidateData = async () => {
    setLoading(true);
    try {
      const response = await axios.get(`/api/candidates/${candidateId}`);
      const data = response.data;
      
      setCandidateData(data.candidate || {});
      setFormData(data.candidate || {});
      setSeafarersDocs(data.seafarers_docs || []);
      setDceDocs(data.dce_docs || []);
      setValueCourses(data.value_courses || []);
      setLicenses(data.licenses || []);
      setNokDocs(data.nok_docs || []);
      setCountries(data.countries || []);
      setDocumentTypes(data.document_types || []);
      setAddedBy(data.added_by || null);
      setEditedBy(data.edited_by || null);
      setErrors([]);
    } catch (error) {
      console.error('Error fetching candidate data:', error);
      setErrors(['Failed to load candidate data']);
    } finally {
      setLoading(false);
    }
  };

  // Handle form input changes
  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  // Handle address modal input changes
  const handleAddressChange = (e) => {
    const { name, value } = e.target;
    setAddressData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  // Handle additional info changes
  const handleAdditionalInfoChange = (e) => {
    const { name, value } = e.target;
    setAdditionalInfo(prev => ({
      ...prev,
      [name]: value
    }));
  };

  // Submit basic details form
  const handleBasicDetailsSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post(`/candidate/edit/${candidateId}`, formData);
      alert('Candidate updated successfully');
      fetchCandidateData();
    } catch (error) {
      setErrors(error.response?.data?.errors || ['Error updating candidate']);
    }
  };

  // Submit address
  const handleAddressSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('/candidate/saveAddress', {
        candidate_id: candidateId,
        ...addressData
      });
      setShowAddressModal(false);
      fetchCandidateData();
    } catch (error) {
      console.error('Error saving address:', error);
      setErrors(['Error saving address']);
    }
  };

  // Submit additional info
  const handleAdditionalInfoSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('/candidate/saveAdditionalInfo', {
        candidate_id: candidateId,
        ...additionalInfo
      });
      setShowAdditionalModal(false);
      fetchCandidateData();
    } catch (error) {
      console.error('Error saving additional info:', error);
      setErrors(['Error saving additional info']);
    }
  };

  // Delete document
  const handleDeleteDocument = async (docId, type) => {
    if (window.confirm('Are you sure you want to delete this document?')) {
      try {
        await axios.delete(`/candidate/deleteDocument/${docId}?type=${type}`);
        fetchCandidateData();
      } catch (error) {
        console.error('Error deleting document:', error);
        setErrors(['Error deleting document']);
      }
    }
  };

  // Format date for display
  const formatDate = (date) => {
    if (!date) return '-';
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day}-${month}-${year}`;
  };

  if (loading) {
    return (
      <div className="container-fluid mt-4">
        <div className="alert alert-info">Loading candidate data...</div>
      </div>
    );
  }

  return (
    <div className="container-fluid mt-4">
      {/* Error Display */}
      {errors.length > 0 && (
        <div className="alert alert-danger">
          <ul className="mb-0">
            {errors.map((error, idx) => (
              <li key={idx}>{error}</li>
            ))}
          </ul>
        </div>
      )}

      <div className="card shadow">
        <div className="card-body">
          {/* Main Tab Navigation */}
          <div className="custom-tabs-wrapper">
            <ul className="nav nav-tabs" role="tablist">
              <li className="nav-item">
                <a
                  className={`nav-link ${activeMainTab === 'basic_details' ? 'active' : ''}`}
                  id="basic_details-tab"
                  onClick={() => setActiveMainTab('basic_details')}
                  role="tab"
                  style={{ cursor: 'pointer' }}
                >
                  Basic Details
                </a>
              </li>
              <li className="nav-item">
                <a
                  className={`nav-link ${activeMainTab === 'seafarers_documents' ? 'active' : ''}`}
                  id="seafarers_documents-tab"
                  onClick={() => setActiveMainTab('seafarers_documents')}
                  role="tab"
                  style={{ cursor: 'pointer' }}
                >
                  Seafarers Documents
                </a>
              </li>
            </ul>
          </div>

          <div className="tab-content" id="myTabContent">
            {/* Basic Details Tab */}
            {activeMainTab === 'basic_details' && (
              <div className="tab-pane fade show active" id="basic_details" role="tabpanel">
                {/* Sub-tabs for Basic Details */}
                <div className="d-flex justify-content-start my-1 nav nav-tabs" role="tablist">
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'BasicDetail' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('BasicDetail')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Basic Info</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Address' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Address')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Address</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Nok' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Nok')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>NOK</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'AdditionalInfo' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('AdditionalInfo')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Additional Info</strong>
                  </a>
                </div>

                {/* Basic Info Sub-tab */}
                {activeSeafarersTab === 'BasicDetail' && (
                  <BasicDetailsForm
                    formData={formData}
                    handleInputChange={handleInputChange}
                    handleSubmit={handleBasicDetailsSubmit}
                    candidateData={candidateData}
                    addedBy={addedBy}
                    editedBy={editedBy}
                    formatDate={formatDate}
                  />
                )}

                {/* Address Sub-tab */}
                {activeSeafarersTab === 'Address' && (
                  <AddressSection
                    addressData={addressData}
                    candidateData={candidateData}
                    onEdit={() => setShowAddressModal(true)}
                  />
                )}

                {/* NOK Sub-tab */}
                {activeSeafarersTab === 'Nok' && (
                  <NokSection
                    nokDocs={nokDocs}
                    onAddNew={() => setShowNokModal(true)}
                  />
                )}

                {/* Additional Info Sub-tab */}
                {activeSeafarersTab === 'AdditionalInfo' && (
                  <AdditionalInfoSection
                    additionalInfo={additionalInfo}
                    candidateData={candidateData}
                    onEdit={() => setShowAdditionalModal(true)}
                  />
                )}
              </div>
            )}

            {/* Seafarers Documents Tab */}
            {activeMainTab === 'seafarers_documents' && (
              <div className="tab-pane fade show active" id="seafarers_documents" role="tabpanel">
                {/* Seafarers Sub-tabs */}
                <div className="d-flex justify-content-left my-1 nav nav-tabs" role="tablist">
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Passport' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Passport')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Passport</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Cdc' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Cdc')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>CDC</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Licence' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Licence')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Licence</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Documents' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Documents')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>STCW</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'Visa' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('Visa')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Visa</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'DceDoc' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('DceDoc')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>DCE</strong>
                  </a>
                  <a
                    className={`nav-link px-1 py-1 small ${activeSeafarersTab === 'ValueAddedDoc' ? 'active' : ''}`}
                    onClick={() => setActiveSeafarersTab('ValueAddedDoc')}
                    role="tab"
                    style={{ cursor: 'pointer' }}
                  >
                    <strong>Value Added Course</strong>
                  </a>
                </div>

                {/* Passport Section */}
                {activeSeafarersTab === 'Passport' && (
                  <PassportSection
                    seafarersDocs={seafarersDocs}
                    onAddNew={() => setShowPassportModal(true)}
                    onDelete={(id) => handleDeleteDocument(id, 'seafarers')}
                    formatDate={formatDate}
                  />
                )}

                {/* CDC Section */}
                {activeSeafarersTab === 'Cdc' && (
                  <CdcSection
                    seafarersDocs={seafarersDocs}
                    onAddNew={() => setShowCdcModal(true)}
                    onDelete={(id) => handleDeleteDocument(id, 'seafarers')}
                    formatDate={formatDate}
                  />
                )}

                {/* License Section */}
                {activeSeafarersTab === 'Licence' && (
                  <LicenseSection
                    licenses={licenses}
                    onAddNew={() => setShowLicenseModal(true)}
                    onDelete={(id) => handleDeleteDocument(id, 'license')}
                    formatDate={formatDate}
                  />
                )}

                {/* STCW Documents Section */}
                {activeSeafarersTab === 'Documents' && (
                  <StcwDocumentsSection
                    seafarersDocs={seafarersDocs}
                    onDelete={(id) => handleDeleteDocument(id, 'seafarers')}
                    formatDate={formatDate}
                  />
                )}

                {/* Visa Section */}
                {activeSeafarersTab === 'Visa' && (
                  <VisaSection
                    seafarersDocs={seafarersDocs}
                    onDelete={(id) => handleDeleteDocument(id, 'seafarers')}
                    formatDate={formatDate}
                  />
                )}

                {/* DCE Section */}
                {activeSeafarersTab === 'DceDoc' && (
                  <DceDocSection
                    dceDocs={dceDocs}
                    onDelete={(id) => handleDeleteDocument(id, 'dce')}
                    formatDate={formatDate}
                  />
                )}

                {/* Value Added Course Section */}
                {activeSeafarersTab === 'ValueAddedDoc' && (
                  <ValueAddedDocSection
                    valueCourses={valueCourses}
                    onDelete={(id) => handleDeleteDocument(id, 'value')}
                    formatDate={formatDate}
                  />
                )}
              </div>
            )}
          </div>
        </div>
      </div>

      {/* Modals */}
      <AddressModal
        show={showAddressModal}
        addressData={addressData}
        handleChange={handleAddressChange}
        handleSubmit={handleAddressSubmit}
        onClose={() => setShowAddressModal(false)}
        countries={countries}
      />

      <NokModal
        show={showNokModal}
        onClose={() => setShowNokModal(false)}
        candidateId={candidateId}
        onSubmitSuccess={fetchCandidateData}
      />

      <AdditionalInfoModal
        show={showAdditionalModal}
        additionalInfo={additionalInfo}
        handleChange={handleAdditionalInfoChange}
        handleSubmit={handleAdditionalInfoSubmit}
        onClose={() => setShowAdditionalModal(false)}
      />

      <PassportModal
        show={showPassportModal}
        countries={countries}
        documentTypes={documentTypes}
        onClose={() => setShowPassportModal(false)}
        candidateId={candidateId}
        onSubmitSuccess={fetchCandidateData}
      />

      <CdcModal
        show={showCdcModal}
        countries={countries}
        documentTypes={documentTypes}
        onClose={() => setShowCdcModal(false)}
        candidateId={candidateId}
        onSubmitSuccess={fetchCandidateData}
      />

      <LicenseModal
        show={showLicenseModal}
        onClose={() => setShowLicenseModal(false)}
        candidateId={candidateId}
        onSubmitSuccess={fetchCandidateData}
      />
    </div>
  );
};

// Sub-components

const BasicDetailsForm = ({ formData, handleInputChange, handleSubmit, candidateData, addedBy, editedBy, formatDate }) => {
  return (
    <form onSubmit={handleSubmit} encType="multipart/form-data" autoComplete="off">
      <div className="container-fluid p-1" style={{ maxHeight: '85vh', overflowY: 'auto' }}>
        <div className="form-row small">
          <div className="form-group col-md-2" style={{ maxWidth: '120px' }}>
            <label>First Name *</label>
            <input
              type="text"
              name="fname"
              className="form-control form-control-sm"
              value={formData.fname || ''}
              onChange={handleInputChange}
              required
            />
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '140px' }}>
            <label>Middle Name</label>
            <input
              type="text"
              name="mname"
              className="form-control form-control-sm"
              value={formData.mname || ''}
              onChange={handleInputChange}
            />
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '140px' }}>
            <label>Last Name *</label>
            <input
              type="text"
              name="lname"
              className="form-control form-control-sm"
              value={formData.lname || ''}
              onChange={handleInputChange}
              required
            />
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '140px' }}>
            <label>Date of Birth</label>
            <input
              type="date"
              name="dob"
              className="form-control form-control-sm"
              value={formData.dob ? formData.dob.split(' ')[0] : ''}
              onChange={handleInputChange}
            />
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '140px' }}>
            <label>Gender</label>
            <select
              name="gender"
              className="form-control form-control-sm"
              value={formData.gender || ''}
              onChange={handleInputChange}
            >
              <option value="">Select</option>
              <option value="M">Male</option>
              <option value="F">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '120px' }}>
            <label>Nationality</label>
            <input
              type="text"
              name="nationality"
              className="form-control form-control-sm"
              value={formData.nationality || ''}
              onChange={handleInputChange}
            />
          </div>
        </div>

        <div className="form-row small">
          <div className="form-group col-md-2" style={{ maxWidth: '120px' }}>
            <label>Religion</label>
            <input
              type="text"
              name="religion"
              className="form-control form-control-sm"
              value={formData.religion || ''}
              onChange={handleInputChange}
            />
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '120px' }}>
            <label>Marital Status</label>
            <select
              name="marital_status"
              className="form-control form-control-sm"
              value={formData.marital_status || ''}
              onChange={handleInputChange}
            >
              <option value="">Select</option>
              <option value="Single">Single</option>
              <option value="Married">Married</option>
              <option value="Divorced">Divorced</option>
              <option value="Widowed">Widowed</option>
            </select>
          </div>

          <div className="form-group col-md-2" style={{ maxWidth: '120px' }}>
            <label>Blood Group</label>
            <input
              type="text"
              name="blood_group"
              className="form-control form-control-sm"
              value={formData.blood_group || ''}
              onChange={handleInputChange}
            />
          </div>
        </div>

        <div className="form-group mt-3">
          <button type="submit" className="btn btn-primary btn-sm">
            Update Candidate
          </button>
        </div>

        <div className="form-row mt-4">
          <div className="form-group col-12">
            <small>Candidate ID: <strong>{candidateData.id}</strong></small><br />
            {addedBy ? (
              <small>Added by <strong>{addedBy.fname} {addedBy.lname}</strong> on {formatDate(candidateData.created_at)}</small>
            ) : (
              <small>Created at: {formatDate(candidateData.created_at)}</small>
            )}<br />
            {editedBy ? (
              <small>Edited by <strong>{editedBy.fname} {editedBy.lname}</strong> on {formatDate(candidateData.updated_at)}</small>
            ) : (
              <small>Last updated at: {formatDate(candidateData.updated_at)}</small>
            )}
          </div>
        </div>
      </div>
    </form>
  );
};

const AddressSection = ({ addressData, candidateData, onEdit }) => {
  const hasAddress = candidateData.state_id || candidateData.email_id;

  return (
    <div>
      <div className="d-flex justify-content-end mb-2">
        <button
          type="button"
          className="btn btn-sm btn-info"
          onClick={onEdit}
        >
          <i className="fas fa-edit"></i> {hasAddress ? 'Edit' : 'Add'} Address
        </button>
      </div>

      {hasAddress && (
        <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
          <tbody>
            <tr>
              <td className="small">House No</td>
              <td className="small">{candidateData.house_no || '-'}</td>
            </tr>
            <tr>
              <td className="small">Building Name</td>
              <td className="small">{candidateData.building_name || '-'}</td>
            </tr>
            <tr>
              <td className="small">Street/Area</td>
              <td className="small">{candidateData.street_area || '-'}</td>
            </tr>
            <tr>
              <td className="small">City</td>
              <td className="small">{candidateData.city || '-'}</td>
            </tr>
            <tr>
              <td className="small">State</td>
              <td className="small">{candidateData.state_id || '-'}</td>
            </tr>
            <tr>
              <td className="small">Country</td>
              <td className="small">{candidateData.country_id || '-'}</td>
            </tr>
            <tr>
              <td className="small">Email</td>
              <td className="small">{candidateData.email_id || '-'}</td>
            </tr>
            <tr>
              <td className="small">Contact 1</td>
              <td className="small">{candidateData.contact1 || '-'}</td>
            </tr>
            <tr>
              <td className="small">Contact 2</td>
              <td className="small">{candidateData.contact2 || '-'}</td>
            </tr>
          </tbody>
        </table>
      )}
    </div>
  );
};

const NokSection = ({ nokDocs, onAddNew }) => {
  return (
    <div>
      <div className="d-flex justify-content-end mb-2">
        <button
          type="button"
          className="btn btn-sm btn-info"
          onClick={onAddNew}
        >
          <i className="fas fa-plus"></i> Add New NOK
        </button>
      </div>

      {nokDocs.length > 0 && (
        <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
          <thead>
            <tr>
              <th>Name</th>
              <th>Relationship</th>
              <th>Contact</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {nokDocs.map((nok) => (
              <tr key={nok.id}>
                <td className="small">{nok.name || '-'}</td>
                <td className="small">{nok.relationship || '-'}</td>
                <td className="small">{nok.contact || '-'}</td>
                <td className="small">
                  <a href="#" className="text-danger">Delete</a>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
};

const AdditionalInfoSection = ({ additionalInfo, candidateData, onEdit }) => {
  const hasInfo = candidateData.height;

  return (
    <div>
      <div className="d-flex justify-content-end mb-2">
        <button
          type="button"
          className="btn btn-sm btn-info"
          onClick={onEdit}
        >
          <i className="fas fa-edit"></i> {hasInfo ? 'Edit' : 'Add'} Additional Info
        </button>
      </div>

      {hasInfo && (
        <table className="table table-bordered table-sm">
          <tbody>
            <tr>
              <td className="small">Height</td>
              <td className="small">{candidateData.height || '-'}</td>
              <td className="small">Weight</td>
              <td className="small">{candidateData.weight || '-'}</td>
            </tr>
            <tr>
              <td className="small">Eye Colour</td>
              <td className="small">{candidateData.eye_color?.toUpperCase() || '-'}</td>
              <td className="small">Hair Colour</td>
              <td className="small">{candidateData.hair_color?.toUpperCase() || '-'}</td>
            </tr>
            <tr>
              <td className="small">Identification Mark</td>
              <td className="small">{candidateData.identification_mark?.toUpperCase() || '-'}</td>
              <td className="small">BMI</td>
              <td className="small">{candidateData.bmi?.toUpperCase() || '-'}</td>
            </tr>
            <tr>
              <td className="small">Boiler Suit Size</td>
              <td className="small">{candidateData.boiler_suit_size || '-'}</td>
              <td className="small">Shoe Size</td>
              <td className="small">{candidateData.shoe_size || '-'}</td>
            </tr>
          </tbody>
        </table>
      )}
    </div>
  );
};

const PassportSection = ({ seafarersDocs, onAddNew, onDelete, formatDate }) => {
  const passportDocs = seafarersDocs.filter(doc => doc.document_name === 'Passport');

  return (
    <div>
      <div className="d-flex justify-content-end mb-2">
        <button
          type="button"
          className="btn btn-sm btn-info"
          onClick={onAddNew}
        >
          <i className="fas fa-plus"></i> Add Passport
        </button>
      </div>

      <table className="table table-bordered table-sm" style={{ fontSize: '12px', width: '100%' }}>
        <thead>
          <tr>
            <th className="small">Passport No.</th>
            <th className="small">Issue Date</th>
            <th className="small">Expiry Date</th>
            <th className="small">Country</th>
            <th className="small">Place of Issue</th>
            <th className="small">Document</th>
            <th className="small">Action</th>
          </tr>
        </thead>
        <tbody>
          {passportDocs.length > 0 ? (
            passportDocs.map((doc) => (
              <tr key={doc.id}>
                <td className="small">{doc.certificate_number || '-'}</td>
                <td className="small">{formatDate(doc.issue_date)}</td>
                <td className="small">{formatDate(doc.expiry_date)}</td>
                <td className="small">{doc.country_name?.toUpperCase() || '-'}</td>
                <td className="small">{doc.place_of_issue?.toUpperCase() || '-'}</td>
                <td className="small">
                  {doc.file_path ? (
                    <a href={doc.file_path} target="_blank" rel="noopener noreferrer" className="text-info">
                      View
                    </a>
                  ) : (
                    'N/A'
                  )}
                </td>
                <td className="small">
                  <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(doc.id); }}>
                    Delete
                  </a>{' '}
                  | <a href="#" className="text-primary">Edit</a>
                </td>
              </tr>
            ))
          ) : (
            <tr>
              <td colSpan="7" className="text-center">No passport documents found</td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  );
};

const CdcSection = ({ seafarersDocs, onAddNew, onDelete, formatDate }) => {
  const cdcDocs = seafarersDocs.filter(doc => doc.document_name === 'Seaman Book');

  return (
    <div>
      <div className="d-flex justify-content-end mb-2">
        <button
          type="button"
          className="btn btn-sm btn-info"
          onClick={onAddNew}
        >
          <i className="fas fa-plus"></i> Add CDC
        </button>
      </div>

      <table className="table table-bordered table-sm" style={{ fontSize: '12px', width: '100%' }}>
        <thead>
          <tr>
            <th className="small">CDC No.</th>
            <th className="small">Issue Date</th>
            <th className="small">Expiry Date</th>
            <th className="small">Country</th>
            <th className="small">Place of Issue</th>
            <th className="small">Document</th>
            <th className="small">Action</th>
          </tr>
        </thead>
        <tbody>
          {cdcDocs.length > 0 ? (
            cdcDocs.map((doc) => (
              <tr key={doc.id}>
                <td className="small">{doc.certificate_number || '-'}</td>
                <td className="small">{formatDate(doc.issue_date)}</td>
                <td className="small">{formatDate(doc.expiry_date)}</td>
                <td className="small">{doc.country_name?.toUpperCase() || '-'}</td>
                <td className="small">{doc.place_of_issue?.toUpperCase() || '-'}</td>
                <td className="small">
                  {doc.file_path ? (
                    <a href={doc.file_path} target="_blank" rel="noopener noreferrer" className="text-info">
                      View
                    </a>
                  ) : (
                    'N/A'
                  )}
                </td>
                <td className="small">
                  <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(doc.id); }}>
                    Delete
                  </a>{' '}
                  | <a href="#" className="text-primary">Edit</a>
                </td>
              </tr>
            ))
          ) : (
            <tr>
              <td colSpan="7" className="text-center">No CDC documents found</td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  );
};

const LicenseSection = ({ licenses, onAddNew, onDelete, formatDate }) => {
  return (
    <div>
      <div className="d-flex justify-content-end mb-2">
        <button
          type="button"
          className="btn btn-sm btn-info"
          onClick={onAddNew}
        >
          <i className="fas fa-plus"></i> Add License
        </button>
      </div>

      <div className="table-responsive">
        <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
          <thead>
            <tr>
              <th className="small">Type</th>
              <th className="small">Document Number</th>
              <th className="small">Rank</th>
              <th className="small">Original Issue Date</th>
              <th className="small">Expiry Date</th>
              <th className="small">Action</th>
            </tr>
          </thead>
          <tbody>
            {licenses.length > 0 ? (
              licenses.map((license) => (
                <tr key={license.id}>
                  <td className="small">{license.type?.replace(/_/g, ' ').toUpperCase() || '-'}</td>
                  <td className="small">{license.document_number || '-'}</td>
                  <td className="small">{license.rank?.toUpperCase() || '-'}</td>
                  <td className="small">{formatDate(license.original_issue_date)}</td>
                  <td className="small">{formatDate(license.expiry_date)}</td>
                  <td className="small">
                    <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(license.id); }}>
                      Delete
                    </a>{' '}
                    | <a href="#" className="text-primary">Edit</a>
                  </td>
                </tr>
              ))
            ) : (
              <tr>
                <td colSpan="6" className="text-center">No licenses found</td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
};

const StcwDocumentsSection = ({ seafarersDocs, onDelete, formatDate }) => {
  const excluded = ['Passport', 'Seaman Book', 'VISA Copy'];
  const stcwDocs = seafarersDocs.filter(doc => !excluded.includes(doc.document_name));

  return (
    <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
      <thead>
        <tr>
          <th className="small">Country</th>
          <th className="small">Document Name</th>
          <th className="small">Certificate Number</th>
          <th className="small">Expiry Date</th>
          <th className="small">Action</th>
        </tr>
      </thead>
      <tbody>
        {stcwDocs.length > 0 ? (
          stcwDocs.map((doc) => (
            <tr key={doc.id}>
              <td className="small">{doc.country_name?.toUpperCase() || '-'}</td>
              <td className="small">{doc.document_name || '-'}</td>
              <td className="small">{doc.certificate_number || '-'}</td>
              <td className="small">{formatDate(doc.expiry_date)}</td>
              <td className="small">
                <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(doc.id); }}>
                  Delete
                </a>
              </td>
            </tr>
          ))
        ) : (
          <tr>
            <td colSpan="5" className="text-center">No STCW documents found</td>
          </tr>
        )}
      </tbody>
    </table>
  );
};

const VisaSection = ({ seafarersDocs, onDelete, formatDate }) => {
  const visaDocs = seafarersDocs.filter(doc => doc.document_name === 'VISA Copy');

  return (
    <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
      <thead>
        <tr>
          <th className="small">Country</th>
          <th className="small">Visa Number</th>
          <th className="small">Expiry Date</th>
          <th className="small">Action</th>
        </tr>
      </thead>
      <tbody>
        {visaDocs.length > 0 ? (
          visaDocs.map((doc) => (
            <tr key={doc.id}>
              <td className="small">{doc.country_name?.toUpperCase() || '-'}</td>
              <td className="small">{doc.certificate_number || '-'}</td>
              <td className="small">{formatDate(doc.expiry_date)}</td>
              <td className="small">
                <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(doc.id); }}>
                  Delete
                </a>
              </td>
            </tr>
          ))
        ) : (
          <tr>
            <td colSpan="4" className="text-center">No visa documents found</td>
          </tr>
        )}
      </tbody>
    </table>
  );
};

const DceDocSection = ({ dceDocs, onDelete, formatDate }) => {
  return (
    <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
      <thead>
        <tr>
          <th className="small">Country</th>
          <th className="small">Document Name</th>
          <th className="small">Certificate Number</th>
          <th className="small">Issue Date</th>
          <th className="small">Expiry Date</th>
          <th className="small">Action</th>
        </tr>
      </thead>
      <tbody>
        {dceDocs.length > 0 ? (
          dceDocs.map((doc) => (
            <tr key={doc.id}>
              <td className="small">{doc.country_name?.toUpperCase() || '-'}</td>
              <td className="small">{doc.document_name || '-'}</td>
              <td className="small">{doc.certificate_number || '-'}</td>
              <td className="small">{formatDate(doc.issue_date)}</td>
              <td className="small">{formatDate(doc.expiry_date)}</td>
              <td className="small">
                <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(doc.id); }}>
                  Delete
                </a> | <a href="#" className="text-primary">Edit</a>
              </td>
            </tr>
          ))
        ) : (
          <tr>
            <td colSpan="6" className="text-center">No DCE documents found</td>
          </tr>
        )}
      </tbody>
    </table>
  );
};

const ValueAddedDocSection = ({ valueCourses, onDelete, formatDate }) => {
  return (
    <table className="table table-bordered table-sm" style={{ fontSize: '12px' }}>
      <thead>
        <tr>
          <th className="small">Country</th>
          <th className="small">Document Name</th>
          <th className="small">Certificate Number</th>
          <th className="small">Issue Date</th>
          <th className="small">Expiry Date</th>
          <th className="small">Action</th>
        </tr>
      </thead>
      <tbody>
        {valueCourses.length > 0 ? (
          valueCourses.map((course) => (
            <tr key={course.id}>
              <td className="small">{course.country_name?.toUpperCase() || '-'}</td>
              <td className="small">{course.document_name || '-'}</td>
              <td className="small">{course.certificate_number || '-'}</td>
              <td className="small">{formatDate(course.issue_date)}</td>
              <td className="small">{formatDate(course.expiry_date)}</td>
              <td className="small">
                <a href="#" className="text-danger" onClick={(e) => { e.preventDefault(); onDelete(course.id); }}>
                  Delete
                </a> | <a href="#" className="text-primary">Edit</a>
              </td>
            </tr>
          ))
        ) : (
          <tr>
            <td colSpan="6" className="text-center">No value added courses found</td>
          </tr>
        )}
      </tbody>
    </table>
  );
};

// Modal Components

const AddressModal = ({ show, addressData, handleChange, handleSubmit, onClose, countries }) => {
  if (!show) return null;

  return (
    <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
      <div className="modal-dialog modal-lg">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">Add / Edit Address</h5>
            <button type="button" className="close" onClick={onClose}>
              <span>&times;</span>
            </button>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="modal-body row">
              <div className="form-group col-md-6">
                <label>House No</label>
                <input
                  type="text"
                  name="house_no"
                  className="form-control form-control-sm"
                  value={addressData.house_no || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Building Name</label>
                <input
                  type="text"
                  name="building_name"
                  className="form-control form-control-sm"
                  value={addressData.building_name || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Street/Area</label>
                <input
                  type="text"
                  name="street_area"
                  className="form-control form-control-sm"
                  value={addressData.street_area || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>City</label>
                <input
                  type="text"
                  name="city"
                  className="form-control form-control-sm"
                  value={addressData.city || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>State</label>
                <input
                  type="text"
                  name="state"
                  className="form-control form-control-sm"
                  value={addressData.state || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Country</label>
                <select
                  name="country"
                  className="form-control form-control-sm"
                  value={addressData.country || ''}
                  onChange={handleChange}
                >
                  <option value="">Select Country</option>
                  {countries.map(country => (
                    <option key={country.id} value={country.id}>{country.name}</option>
                  ))}
                </select>
              </div>
              <div className="form-group col-md-6">
                <label>Email</label>
                <input
                  type="email"
                  name="email"
                  className="form-control form-control-sm"
                  value={addressData.email || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Contact 1</label>
                <input
                  type="text"
                  name="contact1"
                  className="form-control form-control-sm"
                  value={addressData.contact1 || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Contact 2</label>
                <input
                  type="text"
                  name="contact2"
                  className="form-control form-control-sm"
                  value={addressData.contact2 || ''}
                  onChange={handleChange}
                />
              </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-secondary" onClick={onClose}>
                Cancel
              </button>
              <button type="submit" className="btn btn-primary">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

const NokModal = ({ show, onClose, candidateId, onSubmitSuccess }) => {
  const [nokData, setNokData] = useState({});

  const handleChange = (e) => {
    const { name, value } = e.target;
    setNokData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('/candidate/saveNok', {
        candidate_id: candidateId,
        ...nokData
      });
      onClose();
      onSubmitSuccess();
    } catch (error) {
      console.error('Error saving NOK:', error);
    }
  };

  if (!show) return null;

  return (
    <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
      <div className="modal-dialog modal-lg">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">Add / Edit NOK</h5>
            <button type="button" className="close" onClick={onClose}>
              <span>&times;</span>
            </button>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="modal-body">
              <div className="form-group">
                <label>NOK Name</label>
                <input
                  type="text"
                  name="nok_name"
                  className="form-control form-control-sm"
                  value={nokData.nok_name || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Relationship</label>
                <input
                  type="text"
                  name="nok_relationship"
                  className="form-control form-control-sm"
                  value={nokData.nok_relationship || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Contact Number</label>
                <input
                  type="text"
                  name="nok_contact"
                  className="form-control form-control-sm"
                  value={nokData.nok_contact || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Date of Birth</label>
                <input
                  type="date"
                  name="nok_dob"
                  className="form-control form-control-sm"
                  value={nokData.nok_dob || ''}
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Remark</label>
                <textarea
                  name="nok_remark"
                  className="form-control form-control-sm"
                  value={nokData.nok_remark || ''}
                  onChange={handleChange}
                  rows="3"
                />
              </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-secondary" onClick={onClose}>
                Cancel
              </button>
              <button type="submit" className="btn btn-primary">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

const AdditionalInfoModal = ({ show, additionalInfo, handleChange, handleSubmit, onClose }) => {
  if (!show) return null;

  return (
    <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
      <div className="modal-dialog modal-lg">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">Add / Edit Additional Info</h5>
            <button type="button" className="close" onClick={onClose}>
              <span>&times;</span>
            </button>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="modal-body">
              <div className="form-row">
                <div className="form-group col-md-6">
                  <label>Height</label>
                  <input
                    type="text"
                    name="height"
                    className="form-control form-control-sm"
                    value={additionalInfo.height || ''}
                    onChange={handleChange}
                  />
                </div>
                <div className="form-group col-md-6">
                  <label>Weight</label>
                  <input
                    type="text"
                    name="weight"
                    className="form-control form-control-sm"
                    value={additionalInfo.weight || ''}
                    onChange={handleChange}
                  />
                </div>
              </div>
              <div className="form-row">
                <div className="form-group col-md-6">
                  <label>Eye Colour</label>
                  <input
                    type="text"
                    name="eye_color"
                    className="form-control form-control-sm"
                    value={additionalInfo.eye_color || ''}
                    onChange={handleChange}
                  />
                </div>
                <div className="form-group col-md-6">
                  <label>Hair Colour</label>
                  <input
                    type="text"
                    name="hair_color"
                    className="form-control form-control-sm"
                    value={additionalInfo.hair_color || ''}
                    onChange={handleChange}
                  />
                </div>
              </div>
              <div className="form-row">
                <div className="form-group col-md-6">
                  <label>Identification Mark</label>
                  <input
                    type="text"
                    name="identification_mark"
                    className="form-control form-control-sm"
                    value={additionalInfo.identification_mark || ''}
                    onChange={handleChange}
                  />
                </div>
                <div className="form-group col-md-6">
                  <label>BMI</label>
                  <input
                    type="text"
                    name="bmi"
                    className="form-control form-control-sm"
                    value={additionalInfo.bmi || ''}
                    onChange={handleChange}
                  />
                </div>
              </div>
              <div className="form-row">
                <div className="form-group col-md-6">
                  <label>Boiler Suit Size</label>
                  <input
                    type="text"
                    name="boiler_suit_size"
                    className="form-control form-control-sm"
                    value={additionalInfo.boiler_suit_size || ''}
                    onChange={handleChange}
                  />
                </div>
                <div className="form-group col-md-6">
                  <label>Shoe Size</label>
                  <input
                    type="text"
                    name="shoe_size"
                    className="form-control form-control-sm"
                    value={additionalInfo.shoe_size || ''}
                    onChange={handleChange}
                  />
                </div>
              </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-secondary" onClick={onClose}>
                Cancel
              </button>
              <button type="submit" className="btn btn-primary">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

const PassportModal = ({ show, countries, documentTypes, onClose, candidateId, onSubmitSuccess }) => {
  const [formData, setFormData] = useState({});

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('/candidate/saveDocuments', {
        ...formData,
        candidate_id: candidateId,
        document_type_id: documentTypes.find(dt => dt.name === 'Passport')?.id
      });
      onClose();
      onSubmitSuccess();
    } catch (error) {
      console.error('Error saving passport:', error);
    }
  };

  if (!show) return null;

  return (
    <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
      <div className="modal-dialog modal-lg">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">Add / Edit Passport</h5>
            <button type="button" className="close" onClick={onClose}>
              <span>&times;</span>
            </button>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="modal-body row">
              <div className="form-group col-md-6">
                <label>Country</label>
                <select
                  name="country_id"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                >
                  <option value="">Select Country</option>
                  {countries.map(country => (
                    <option key={country.id} value={country.id}>{country.name}</option>
                  ))}
                </select>
              </div>
              <div className="form-group col-md-6">
                <label>Certificate Number</label>
                <input
                  type="text"
                  name="certificate_number"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Place of Issue</label>
                <input
                  type="text"
                  name="place_of_issue"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Issue Date</label>
                <input
                  type="date"
                  name="issue_date"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Expiry Date</label>
                <input
                  type="date"
                  name="expiry_date"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-12">
                <label>Upload Document</label>
                <input
                  type="file"
                  name="file_path"
                  className="form-control-file"
                  onChange={handleChange}
                />
              </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-secondary" onClick={onClose}>
                Cancel
              </button>
              <button type="submit" className="btn btn-primary">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

const CdcModal = ({ show, countries, documentTypes, onClose, candidateId, onSubmitSuccess }) => {
  const [formData, setFormData] = useState({});

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('/candidate/saveDocuments', {
        ...formData,
        candidate_id: candidateId,
        document_type_id: documentTypes.find(dt => dt.name === 'Seaman Book')?.id
      });
      onClose();
      onSubmitSuccess();
    } catch (error) {
      console.error('Error saving CDC:', error);
    }
  };

  if (!show) return null;

  return (
    <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
      <div className="modal-dialog modal-lg">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">Add / Edit CDC</h5>
            <button type="button" className="close" onClick={onClose}>
              <span>&times;</span>
            </button>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="modal-body row">
              <div className="form-group col-md-6">
                <label>Country</label>
                <select
                  name="country_id"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                >
                  <option value="">Select Country</option>
                  {countries.map(country => (
                    <option key={country.id} value={country.id}>{country.name}</option>
                  ))}
                </select>
              </div>
              <div className="form-group col-md-6">
                <label>Certificate Number</label>
                <input
                  type="text"
                  name="certificate_number"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Place of Issue</label>
                <input
                  type="text"
                  name="place_of_issue"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Issue Date</label>
                <input
                  type="date"
                  name="issue_date"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-6">
                <label>Expiry Date</label>
                <input
                  type="date"
                  name="expiry_date"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group col-md-12">
                <label>Upload Document</label>
                <input
                  type="file"
                  name="file_path"
                  className="form-control-file"
                  onChange={handleChange}
                />
              </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-secondary" onClick={onClose}>
                Cancel
              </button>
              <button type="submit" className="btn btn-primary">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

const LicenseModal = ({ show, onClose, candidateId, onSubmitSuccess }) => {
  const [formData, setFormData] = useState({});

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await axios.post('/candidate/saveLicense', {
        ...formData,
        candidate_id: candidateId
      });
      onClose();
      onSubmitSuccess();
    } catch (error) {
      console.error('Error saving license:', error);
    }
  };

  if (!show) return null;

  return (
    <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
      <div className="modal-dialog modal-lg">
        <div className="modal-content">
          <div className="modal-header">
            <h5 className="modal-title">Add / Edit License</h5>
            <button type="button" className="close" onClick={onClose}>
              <span>&times;</span>
            </button>
          </div>
          <form onSubmit={handleSubmit}>
            <div className="modal-body">
              <div className="form-group">
                <label>Type</label>
                <input
                  type="text"
                  name="type"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Document Number</label>
                <input
                  type="text"
                  name="document_number"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Rank</label>
                <input
                  type="text"
                  name="rank"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Issue Date</label>
                <input
                  type="date"
                  name="original_issue_date"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
              <div className="form-group">
                <label>Expiry Date</label>
                <input
                  type="date"
                  name="expiry_date"
                  className="form-control form-control-sm"
                  onChange={handleChange}
                />
              </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-secondary" onClick={onClose}>
                Cancel
              </button>
              <button type="submit" className="btn btn-primary">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

export default CandidateEdit;
