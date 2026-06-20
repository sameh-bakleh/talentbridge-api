# GraphQL API

Endpoint: `POST /graphql`  
Auth: `Authorization: Bearer <sanctum-token>` for guarded fields

Paired Swift client: [talentbridge-ios](https://github.com/sameh-bakleh/talentbridge-ios)

## Authentication

### Login

```graphql
mutation Login {
  login(email: "candidate@talentbridge.demo", password: "password") {
    token
    user { id name email role }
  }
}
```

### Current user

```graphql
query Me {
  me { id name email role }
}
```

### Logout

```graphql
mutation Logout {
  logout
}
```

## Jobs

### List with filters

```graphql
query Jobs {
  jobs(
    keyword: "engineer"
    city: "Berlin"
    type: FULL_TIME
    level: SENIOR
    page: 1
    perPage: 15
  ) {
    data {
      id
      title
      city
      employmentType
      level
      status
      isSaved
      company { name }
    }
    paginatorInfo {
      currentPage
      hasMorePages
      total
    }
  }
}
```

### Job details

```graphql
query Job($id: ID!) {
  job(id: $id) {
    id
    title
    description
    city
    employmentType
    level
    salaryMin
    salaryMax
    company { name website }
  }
}
```

## Saved jobs

```graphql
query Saved {
  savedJobs {
    id
    savedAt
    job { id title city company { name } }
  }
}
```

```graphql
mutation Save($jobId: ID!) {
  saveJob(jobId: $jobId) { id }
}

mutation Unsave($jobId: ID!) {
  unsaveJob(jobId: $jobId)
}
```

## Applications

```graphql
mutation Apply($jobId: ID!) {
  applyToJob(jobId: $jobId, coverLetter: "Interested in this role.") {
    id
    status
    job { title }
  }
}
```

```graphql
query MyApplications {
  myApplications {
    id
    status
    coverLetter
    job { id title city }
  }
}
```

### Company updates status

```graphql
mutation Review($id: ID!) {
  updateApplicationStatus(id: $id, status: REVIEWED) {
    id
    status
  }
}
```

## Admin

```graphql
query Pending {
  pendingJobs {
    data { id title status company { name } }
  }
}
```

```graphql
mutation Approve($id: ID!) {
  approveJob(id: $id) { id status }
}

mutation Reject($id: ID!) {
  rejectJob(id: $id, reason: "Incomplete description") { id status }
}
```

## Company — create & publish job

```graphql
mutation CreateJob {
  createJob(input: {
    title: "Senior iOS Engineer"
    description: "Swift, TCA, GraphQL"
    city: "Munich"
    employmentType: FULL_TIME
    level: SENIOR
    salaryMin: 75000
    salaryMax: 95000
  }) {
    id
    status
  }
}
```

```graphql
mutation Publish($id: ID!) {
  publishJob(id: $id) { id status }
}
```

## Error shape

Lighthouse returns GraphQL errors with `message` and optional `extensions`. HTTP 401 when token is invalid. Application validation surfaces as GraphQL errors (safe for clients).

## iOS client

The paired [talentbridge-ios](https://github.com/sameh-bakleh/talentbridge-ios) app consumes this schema via a `GraphQLClient` abstraction. For Apollo codegen, download `graphql/schema.graphql` from this repo into the iOS project.
