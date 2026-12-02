
# SMCC GradeTrack – Peer Review Checklist

## Purpose

This checklist is used by team members to evaluate code changes before they are merged into the main branch of SMCC GradeTrack.

Reviewers should check each item before approving a pull request.

## Peer Review Questions

- [ ] 1. Does the submitted code meet the assigned feature requirements?
- [ ] 2. Does the code follow the naming conventions and formatting rules in STYLE_GUIDE.md?
- [ ] 3. Is the code organized properly according to Laravel's MVC structure?
- [ ] 4. Does the code include appropriate validation and error handling?
- [ ] 5. Are public classes and methods documented with meaningful comments or PHPDoc where appropriate?
- [ ] 6. Does the change avoid exposing passwords, database credentials, or other sensitive information?
- [ ] 7. Have the changes been tested to ensure existing functionality still works?
- [ ] 8. Are database changes handled through Laravel migrations where necessary?
- [ ] 9. Does the pull request contain only relevant files and changes?
- [ ] 10. Is the implementation consistent with SMCC GradeTrack's grading and grade submission scope?

## Review Result

**Pull Request Title:** ______________________________

**Developer:** ______________________________________

**Reviewer:** _______________________________________

**Review Date:** ____________________________________

**Review Decision:**

- [ ] Approved
- [ ] Changes Requested
- [ ] Rejected

## Reviewer Comments

____________________________________________________

____________________________________________________

____________________________________________________

## Review Guidelines

1. Review the code carefully before approving.
2. Identify errors, security issues, and inconsistencies.
3. Provide clear and constructive feedback.
4. Request corrections when necessary.
5. Approve the pull request only when the changes meet the project requirements.

## Project Review Requirement

At least one pull request must use this checklist as part of the peer review process. The reviewer should complete the checklist and provide feedback before the pull request is merged into `main`.
