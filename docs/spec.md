# Color of the Day v2.0

## 1. Summary
Creating a new version of the Color of the Day API. The version 2 does not need to be compatible with version 1, but instead version should remain functional and available. A reverse look up should be added. 

## 2. Goals
- Keep version 1 as is
    - Existing users should not have to change there code 
    - Version 1 will remain available under `/api/` but also `/api/v1`
    - Version 2 should be accessible under `/api/v2`.
- Update project to Laravel 13
    - Ensure composer requirements are correct
- JSON responses will adhere to common practices
    - JSON responses should return a `status` and `data` properties
- A reverse look up
    - Using only a color hex the API should return a json response containing the `date`, `hex`, and `name`. 
    - If possible, this should be accomplished without storing data.  
    - Version 2 colors do not need to match version 1 colors. 
- Include more color names for color hex values
- Update landing page
    - Display the current color of the day using the API. 
    - Use only native JavaScript with no build process.
- Add and update feature tests.
- Nice to have: Incorporate CI tooling into the project. 
