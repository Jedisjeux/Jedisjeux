@viewing_product_store_searches
Feature: Viewing store searches on product's details page
    In order to compare the prices of a product
    As a Visitor
    I want to be able to search the product in stores

    Background:
        Given there is a product "Les Aventuriers du Rail"
        And there is dealer "Promos Jeux de Société" with search URL "https://www.example.com/?search={query}"

    @ui
    Scenario: Viewing a store search on product's details page
        When I check this product's details
        Then I should see a link to search this product on "Promos Jeux de Société" to "https://www.example.com/?search=Les%20Aventuriers%20du%20Rail"
