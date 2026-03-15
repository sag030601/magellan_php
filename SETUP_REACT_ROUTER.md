# React Candidate Edit Component - URL Params Integration

This React component automatically fetches the candidate ID from URL parameters using React Router.

## Installation & Setup

### 1. Install Dependencies

```bash
npm install axios react-router-dom
```

### 2. Configure React Router

Update your main routing file to include the candidate edit route:

```javascript
// App.js or your main routing file
import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import CandidateEdit from './pages/CandidateEdit';

function App() {
  return (
    <Router>
      <Routes>
        {/* Other routes */}
        <Route path="/candidates/:id/edit" element={<CandidateEdit />} />
        {/* Other routes */}
      </Routes>
    </Router>
  );
}

export default App;
```

### 3. Usage

Navigate to the component using any of these URL patterns:

```
/candidates/1/edit
/candidates/123/edit
/candidates/999/edit
```

The component will automatically extract the ID from the URL and fetch the corresponding candidate data.

## How It Works

The component uses React Router's `useParams` hook:

```javascript
const { id: candidateId } = useParams();
```

This extracts the `:id` parameter from the URL and stores it as `candidateId`, which is then used to fetch data from the API.

## Features

✅ **Automatic ID Extraction** - Gets ID from URL parameters  
✅ **Auto-fetching** - Fetches data when component mounts  
✅ **Loading State** - Shows loading message while fetching  
✅ **Error Handling** - Displays error messages if fetch fails  
✅ **Data Refresh** - Refetches data after successful operations  

## API Endpoints Required

The component expects these endpoints:

### GET
```
/api/candidates/{id}
```

Response format:
```json
{
  "candidate": { /* candidate object */ },
  "seafarers_docs": [ /* array */ ],
  "dce_docs": [ /* array */ ],
  "value_courses": [ /* array */ ],
  "licenses": [ /* array */ ],
  "nok_docs": [ /* array */ ],
  "countries": [ /* array */ ],
  "document_types": [ /* array */ ],
  "added_by": { /* user object */ },
  "edited_by": { /* user object */ }
}
```

### POST
```
/candidate/edit/{id}
/candidate/saveAddress
/candidate/saveAdditionalInfo
/candidate/saveDocuments
/candidate/saveNok
/candidate/saveLicense
```

### DELETE
```
/candidate/deleteDocument/{id}?type={type}
```

## Component Props

**None** - The component is fully self-contained. It extracts the ID from the URL automatically.

## State Management

The component manages these states internally:

- `candidateId` - Extracted from URL params
- `activeMainTab` - Current main tab selection
- `activeSeafarersTab` - Current sub-tab selection
- `candidateData` - Main candidate information
- `formData` - Form field values
- `addressData` - Address information
- `additionalInfo` - Physical characteristics
- `seafarersDocs` - Seafarer documents list
- `dceDocs` - DCE documents list
- `valueCourses` - Value added courses list
- `licenses` - Maritime licenses list
- `nokDocs` - Next of Kin list
- `countries` - Country options
- `documentTypes` - Document type options
- `loading` - Loading state
- `errors` - Error messages
- `addedBy` - Who created the record
- `editedBy` - Who last edited the record

## Loading & Error States

**Loading:**
```
Loading candidate data...
```

**Errors:**
- Failed API calls display error messages
- User-friendly error messages are shown at the top of the form

## Date Formatting

All dates are formatted as `dd-mm-YYYY` for display using the `formatDate()` helper function.

## Reusable Components

These components are exported and can be used separately:

- `BasicDetailsForm`
- `AddressSection`
- `NokSection`
- `AdditionalInfoSection`
- `PassportSection`
- `CdcSection`
- `LicenseSection`
- `StcwDocumentsSection`
- `VisaSection`
- `DceDocSection`
- `ValueAddedDocSection`
- Modal components

## Example URLs

```
http://localhost:3000/candidates/1/edit
http://localhost:3000/candidates/101/edit
http://localhost:3000/candidates/9999/edit
```

## Troubleshooting

### Component not loading data
- Check that React Router is properly configured
- Verify the URL format matches `/candidates/:id/edit`
- Check browser console for API errors

### 404 errors
- Ensure your backend API endpoint `/api/candidates/{id}` exists
- Verify the candidate ID is valid in your database

### Forms not updating
- Check that axios is properly installed
- Verify API endpoints are correct
- Check browser network tab for request/response details

## Integration with Existing App

If you have an existing React app, you can add this route:

```javascript
// In your router configuration
{
  path: '/candidates/:id/edit',
  element: <CandidateEdit />
}
```

Then link to it from other components:

```javascript
import { Link } from 'react-router-dom';

<Link to={`/candidates/${candidateId}/edit`}>Edit Candidate</Link>
```

## Data Refresh

The component automatically refreshes data after:
- Form submissions
- Document deletions
- Modal closes after save

This ensures the UI stays in sync with the backend.

## Performance Considerations

- Data fetching happens only on mount and when candidateId changes
- Modals don't re-fetch until closed and reopened
- Async operations show loading/error states
- Large datasets (documents, courses) are stored in separate state arrays

## Security Notes

- Always validate user permissions in your backend
- Implement proper authentication before showing this component
- Use HTTPS for API calls
- Validate all form inputs on the backend
