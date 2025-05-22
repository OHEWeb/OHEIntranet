# Migration Notes:
Use this file to keep notes/reminders about this particular migration.

## Fields to inspect when final data is available
Institution: field_type
Check the mapping of value for this field. Not all source values available in the sample data.

Institution: award_levels
Not available in source data.

## Migration Process
1. Run the _files_ migration.
2. Run _media_ migrations.
   1. _media_doc_
   2. _media_img_
3. Execute the Python script, `process_news_content.py` on the `news.csv`:
    ```shell
    cd docroot/modules/custom/source_data
    python process_news_content.py [input_file_name.csv] [images,text,iframes]
    ```
4. Run the paragraph migrations:
   1. _para_layout_news_
   2. _para_news_text_
   3. _para_news_img_
   4. _para_financial_aid_contacts_
   5. _para_student_records_contacts_
5. Run the _news_ migration.
6. Run the _institution_ migration.

