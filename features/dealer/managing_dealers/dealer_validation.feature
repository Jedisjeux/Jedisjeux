@managing_dealers
Feature: Dealers validation
    In order to avoid making mistakes when managing dealers
    As an Administrator
    I want to be prevented from adding it without specifying required fields

    Background:
        Given I am a logged in administrator

    @ui
    Scenario: Trying to add a new dealer without name
        Given I want to create a new dealer
        When I do not specify its name
        And I try to add it
        Then I should be notified that the name is required
        And this dealer should not be added

    @ui
    Scenario: Trying to add a new dealer with wrong image type
        Given I want to create a new dealer
        When I attach the "philibert.csv" image
        And I try to add it
        Then I should be notified that the file is not a valid image
        And this dealer should not be added

    @ui
    Scenario: Trying to add a search URL without the query placeholder
        Given there is dealer "Philibert"
        And I want to edit "Philibert" dealer
        When I specify its search URL as "https://www.example.com/"
        And I save my changes
        Then I should be notified that the search URL is invalid
